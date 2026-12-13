<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\EcoLedger;
use App\Models\Rayon;
use App\Models\User;
use App\Models\UserAchievement;
use App\Models\WasteCategory;
use App\Models\WasteTransaction;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WasteTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->ensureCanRecord($request);
        $search = trim((string) $request->query('search', ''));
        $rayonId = $request->query('rayon_id', 'all');
        $month = (string) $request->query('month', '');

        $rayons = Rayon::orderBy('name')->get();
        $months = WasteTransaction::availableMonths();

        if ($month === '' && $months->isNotEmpty()) {
            $month = $months->first();
        }

        $query = WasteTransaction::with(['student.rombel', 'rayon', 'wasteCategory', 'officer'])
            ->forMonth($month)
            ->latest('deposited_at')
            ->latest('id');

        if ($search !== '') {
            $escaped = $this->escapeLike($search);
            $matchedId = null;

            if (preg_match('/^\d+$/', $search) === 1) {
                $matchedId = (int) $search;
            } elseif (preg_match('/^ws-(\d+)$/i', $search, $matches) === 1) {
                $matchedId = (int) $matches[1];
            }

            $query->where(function ($q) use ($escaped, $matchedId) {
                $q->whereHas('student', function ($sq) use ($escaped) {
                    $sq->whereRaw("name LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
                });

                if ($matchedId !== null) {
                    $q->orWhere('id', $matchedId);
                }
            });
        }

        if ($rayonId !== 'all' && $rayonId !== '') {
            $query->where('rayon_id', (int) $rayonId);
        }

        $transactions = $query->paginate(8)->withQueryString();
        $activeRayon = ($rayonId !== 'all' && $rayonId !== '') ? $rayons->firstWhere('id', (int) $rayonId) : null;
        $sampleTransaction = WasteTransaction::active()->latest('deposited_at')->latest('id')->first();

        return view('waste-transactions.index', compact(
            'transactions',
            'rayons',
            'months',
            'search',
            'rayonId',
            'month',
            'activeRayon',
            'sampleTransaction',
        ));
    }

    /**
     * Search active siswa with rayon for autocomplete suggestions.
     */
    public function searchStudents(Request $request): JsonResponse
    {
        $this->ensureCanRecord($request);
        $keyword = trim((string) $request->query('q', ''));
        $escaped = $this->escapeLike($keyword);

        $students = User::with(['rayon', 'rombel'])
            ->where('role', 'siswa')
            ->whereNotNull('rayon_id')
            ->where('id', '!=', $request->user()->id)
            ->when($keyword !== '', function ($query) use ($escaped) {
                $query->where(function ($sub) use ($escaped) {
                    $sub->whereRaw("name LIKE ? ESCAPE '!'", ["%{$escaped}%"])
                        ->orWhereRaw("nis LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
                });
            })
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(function (User $student) {
                $nis = $student->nis ?? '—';
                $rayonName = $student->rayon?->name ?? '—';
                $rombelName = $student->rombel?->name ?? '—';

                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'nis' => $nis,
                    'rayon_name' => $rayonName,
                    'rombel_name' => $rombelName,
                    'total_points' => $student->total_points,
                    'label' => "{$student->name} • {$nis} • {$rombelName} • {$rayonName}",
                ];
            });

        return response()->json($students);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $this->ensureCanRecord($request);
        $categories = WasteCategory::whereIn('name', ['Cangkang telur', 'Minyak jelantah'])->orderBy('id')->get();
        $students = User::with(['rayon', 'rombel'])
            ->where('role', 'siswa')
            ->whereNotNull('rayon_id')
            ->where('id', '!=', $request->user()->id)
            ->orderBy('name')
            ->get();

        $oldStudentId = old('student_id');
        $selectedStudent = $oldStudentId
            ? $students->firstWhere('id', (int) $oldStudentId)
            : null;

        return view('waste-transactions.create', compact('categories', 'students', 'selectedStudent'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->ensureCanRecord($request);
        $validated = $request->validate([
            'student_id' => ['nullable', 'integer'],
            'student_query' => ['nullable', 'string', 'max:255'],
            'waste_category_id' => ['required', 'exists:waste_categories,id'],
            'weight' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'deposited_at' => ['required', 'date', 'before_or_equal:'.now()->endOfDay()->format('Y-m-d H:i:s')],
        ]);

        $student = $this->resolveEligibleStudent(
            $request->user(),
            $validated['student_id'] ?? null,
            $validated['student_query'] ?? null
        );

        if (! in_array(WasteCategory::findOrFail($validated['waste_category_id'])->name, ['Cangkang telur', 'Minyak jelantah'], true)) {
            throw ValidationException::withMessages([
                'waste_category_id' => 'Kategori setoran hanya cangkang telur atau minyak jelantah.',
            ]);
        }

        $transaction = DB::transaction(function () use ($validated, $request, $student) {
            $lockedStudent = User::lockForUpdate()->findOrFail($student->id);
            $category = WasteCategory::findOrFail($validated['waste_category_id']);

            $weight = round((float) $validated['weight'], 2);
            $points = (int) round($weight * $category->points_per_kg);
            $carbon = round($weight * (float) $category->carbon_factor, 2);
            $depositedAt = Carbon::parse($validated['deposited_at']);

            if ($depositedAt->format('H:i:s') === '00:00:00') {
                $depositedAt->setTimeFromTimeString(now()->format('H:i:s'));
            }

            $tx = WasteTransaction::create([
                'student_id' => $lockedStudent->id,
                'rayon_id' => $lockedStudent->rayon_id,
                'waste_category_id' => $category->id,
                'weight' => $weight,
                'points' => $points,
                'carbon' => $carbon,
                'officer_id' => $request->user()->id,
                'deposited_at' => $depositedAt,
            ]);

            $lockedStudent->increment('total_points', $points);
            $lockedStudent->refresh();

            EcoLedger::create([
                'user_id' => $lockedStudent->id,
                'waste_transaction_id' => $tx->id,
                'type' => 'setoran',
                'points' => $points,
                'balance_after' => $lockedStudent->total_points,
                'description' => sprintf(
                    'WS-%03d • %s %s %s',
                    $tx->id,
                    $category->name,
                    number_format($weight, 2, ',', '.'),
                    $category->unit ?? 'kg'
                ),
            ]);

            $achievements = Achievement::where('required_points', '<=', $lockedStudent->total_points)->get();
            foreach ($achievements as $achievement) {
                UserAchievement::firstOrCreate(
                    [
                        'user_id' => $lockedStudent->id,
                        'achievement_id' => $achievement->id,
                    ],
                    [
                        'unlocked_at' => $depositedAt,
                    ]
                );
            }

            return $tx;
        });

        return redirect()->route('waste-transactions.show', $transaction);
    }

    /**
     * Void a waste transaction and record a negative correction ledger entry.
     */
    public function void(WasteTransaction $wasteTransaction)
    {
        $wasVoided = false;

        DB::transaction(function () use ($wasteTransaction, &$wasVoided) {
            $tx = WasteTransaction::with('wasteCategory')->lockForUpdate()->findOrFail($wasteTransaction->id);

            if ($tx->isVoided()) {
                $wasVoided = true;

                return;
            }

            $student = User::lockForUpdate()->findOrFail($tx->student_id);
            $tx->update(['voided_at' => now()]);

            $newBalance = max(0, $student->total_points - $tx->points);
            $student->update(['total_points' => $newBalance]);

            EcoLedger::create([
                'user_id' => $student->id,
                'waste_transaction_id' => $tx->id,
                'type' => 'koreksi',
                'points' => -$tx->points,
                'balance_after' => $newBalance,
                'description' => sprintf(
                    'Pembatalan WS-%03d • %s %s %s',
                    $tx->id,
                    $tx->wasteCategory?->name ?? 'Setoran',
                    number_format((float) $tx->weight, 2, ',', '.'),
                    $tx->wasteCategory?->unit ?? 'kg'
                ),
            ]);
        });

        if ($wasVoided) {
            return redirect()->route('waste-transactions.show', $wasteTransaction)
                ->withErrors(['void' => 'Transaksi ini sudah dibatalkan sebelumnya.']);
        }

        return redirect()->route('waste-transactions.show', $wasteTransaction)
            ->with('status', 'Transaksi berhasil dibatalkan dan poin telah dikoreksi.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, WasteTransaction $wasteTransaction)
    {
        $user = $request->user();

        if (! $user->hasOperationalAccess()
            && $user->role === 'siswa'
            && $wasteTransaction->student_id !== $user->id
            && $wasteTransaction->officer_id !== $user->id) {
            abort(403);
        }

        if ($user->role === 'guru') {
            abort(403);
        }

        if ($user->role === 'pembimbing' && $wasteTransaction->rayon_id !== $user->rayon_id) {
            abort(403);
        }

        $wasteTransaction->load(['student.rayon', 'student.rombel', 'rayon', 'wasteCategory', 'officer']);

        return view('waste-transactions.show', compact('wasteTransaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WasteTransaction $wasteTransaction)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WasteTransaction $wasteTransaction)
    {
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WasteTransaction $wasteTransaction)
    {
        abort(404);
    }

    private function resolveEligibleStudent(User $actor, mixed $studentId, ?string $studentQuery): User
    {
        if (! empty($studentId)) {
            $student = User::with(['rayon', 'rombel'])->find((int) $studentId);
        } else {
            $trimmedQuery = trim((string) $studentQuery);

            if ($trimmedQuery === '') {
                throw ValidationException::withMessages([
                    'student_query' => 'Pilih siswa dari daftar saran.',
                ]);
            }

            $matches = User::with(['rayon', 'rombel'])->where('nis', $trimmedQuery)->get();

            if ($matches->count() !== 1) {
                throw ValidationException::withMessages([
                    'student_query' => 'Pilih siswa dari daftar saran.',
                ]);
            }

            $student = $matches->first();
        }

        if (! $student || $student->role !== 'siswa' || $student->rayon_id === null || $student->id === $actor->id) {
            throw ValidationException::withMessages([
                'student_query' => 'Pilih siswa dari daftar yang tersedia.',
            ]);
        }

        return $student;
    }

    private function ensureCanRecord(Request $request): void
    {
        if (! $request->user()->hasOperationalAccess()) {
            abort(403);
        }
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $value);
    }
}
