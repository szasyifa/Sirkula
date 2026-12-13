<?php

namespace App\Http\Controllers;

use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $role = $request->query('role', 'all');
        $rayonId = $request->query('rayon_id');

        $query = User::with(['rayon', 'rombel'])->orderBy('id');

        if ($role !== 'all' && in_array($role, ['admin', 'guru', 'pembimbing', 'siswa'], true)) {
            $query->where('role', $role);
        }

        if ($rayonId) {
            $query->where('rayon_id', (int) $rayonId);
        }

        $users = $query->paginate(12)->withQueryString();

        $studentCount = User::where('role', 'siswa')->count();
        $pembimbingCount = User::where('role', 'pembimbing')->count();
        $managerUsers = User::whereIn('role', ['admin', 'guru'])->orderBy('id')->get();
        $rayons = Rayon::orderBy('name')->get();
        $rombels = Rombel::orderBy('name')->get();

        return view('users.index', compact(
            'users',
            'role',
            'rayonId',
            'studentCount',
            'pembimbingCount',
            'managerUsers',
            'rayons',
            'rombels',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rayons = Rayon::orderBy('name')->get();
        $rombels = Rombel::orderBy('name')->get();

        return view('users.create', compact('rayons', 'rombels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $role = (string) $request->input('role', '');
        $needsRayon = $role === 'siswa';
        $needsRombel = $role === 'siswa';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,guru,pembimbing,siswa'],
            'nis' => ['nullable', 'string', 'max:50', 'unique:users,nis'],
            'rayon_id' => [Rule::requiredIf($needsRayon), 'nullable', 'exists:rayons,id'],
            'rombel_id' => [Rule::requiredIf($needsRombel), 'nullable', 'exists:rombels,id'],
        ]);

        $rayonId = in_array($validated['role'], ['siswa', 'pembimbing'], true)
            ? (! empty($validated['rayon_id']) ? (int) $validated['rayon_id'] : null)
            : null;

        $this->ensureSinglePembimbingPerRayon($validated['role'], $rayonId);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'nis' => ! empty($validated['nis']) ? $validated['nis'] : null,
            'rayon_id' => $rayonId,
            'rombel_id' => $validated['role'] === 'siswa' ? (int) $validated['rombel_id'] : null,
            'total_points' => 0,
        ]);

        $user->load('rayon');

        $message = $user->name.' berhasil ditambahkan • Poin awal 0'
            .($user->rayon ? ' • Rayon '.$user->rayon->name : '');

        return redirect()->route('users.index')
            ->with('user_added', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load(['rayon', 'rombel', 'wasteTransactions' => fn ($q) => $q->active()->with('wasteCategory')->latest('deposited_at')->limit(5)]);

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $rayons = Rayon::orderBy('name')->get();
        $rombels = Rombel::orderBy('name')->get();

        return view('users.edit', compact('user', 'rayons', 'rombels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $role = (string) $request->input('role', '');
        $needsRayon = $role === 'siswa';
        $needsRombel = $role === 'siswa';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'in:admin,guru,pembimbing,siswa'],
            'nis' => ['nullable', 'string', 'max:50', Rule::unique('users', 'nis')->ignore($user->id)],
            'rayon_id' => [Rule::requiredIf($needsRayon), 'nullable', 'exists:rayons,id'],
            'rombel_id' => [Rule::requiredIf($needsRombel), 'nullable', 'exists:rombels,id'],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            throw ValidationException::withMessages([
                'role' => 'Anda tidak dapat mengubah peran akun Anda sendiri.',
            ]);
        }

        if ($user->role === 'admin' && $validated['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'Minimal harus ada satu akun admin aktif.',
            ]);
        }

        $rayonId = in_array($validated['role'], ['siswa', 'pembimbing'], true)
            ? (! empty($validated['rayon_id']) ? (int) $validated['rayon_id'] : null)
            : null;

        $this->ensureSinglePembimbingPerRayon($validated['role'], $rayonId, $user->id);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'nis' => ! empty($validated['nis']) ? $validated['nis'] : null,
            'rayon_id' => $rayonId,
            'rombel_id' => $validated['role'] === 'siswa' ? (int) $validated['rombel_id'] : null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return redirect()->route('users.show', $user)
            ->with('status', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        abort(404);
    }

    private function ensureSinglePembimbingPerRayon(string $role, ?int $rayonId, ?int $ignoreUserId = null): void
    {
        if ($role !== 'pembimbing' || $rayonId === null) {
            return;
        }

        $exists = User::where('role', 'pembimbing')
            ->where('rayon_id', $rayonId)
            ->when($ignoreUserId !== null, fn ($q) => $q->where('id', '!=', $ignoreUserId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'rayon_id' => 'Rayon ini sudah memiliki pembimbing.',
            ]);
        }
    }
}
