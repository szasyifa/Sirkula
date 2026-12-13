<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\InventoryItem;
use App\Models\InventoryMutation;
use App\Models\Rayon;
use App\Models\User;
use App\Models\WasteTransaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load(['rayon', 'rombel']);

        if ($user->role === 'siswa') {
            if ($user->isScheduledOfficerToday()) {
                return $this->petugasDashboard($user);
            }

            return $this->siswaDashboard($user);
        }

        if ($user->role === 'pembimbing') {
            return $this->pembimbingDashboard($user);
        }

        if ($user->role === 'guru') {
            return redirect()->route('weekly-rombel-schedules.index');
        }

        return $this->adminDashboard($user);
    }

    private function siswaDashboard(User $user)
    {
        $rankedRayons = Rayon::rankedWithPoints();
        $totalRayons = $rankedRayons->count();
        $rankedRayon = $user->rayon_id
            ? $rankedRayons->firstWhere('id', $user->rayon_id)
            : null;

        $rayon = $rankedRayon ?? $user->rayon?->load(['pembimbing', 'students']);
        $rayonPoints = $rankedRayon ? $rankedRayon->collectivePoints() : 0;
        $rayonStudentCount = $rayon ? $rayon->students->count() : 0;
        $rayonRank = $rankedRayon
            ? ($rankedRayons->search(fn (Rayon $r) => $r->id === $rankedRayon->id) + 1)
            : 1;

        $latestTransaction = $user->wasteTransactions()
            ->active()
            ->with(['wasteCategory', 'officer'])
            ->latest('deposited_at')
            ->latest('id')
            ->first();

        $achievements = Achievement::orderBy('required_points')->get();
        $unlockedIds = $user->userAchievements()->pluck('achievement_id')->all();
        $unlockedAchievements = $achievements->whereIn('id', $unlockedIds)->values();
        $nextAchievement = $achievements->first(fn (Achievement $a) => ! in_array($a->id, $unlockedIds, true))
            ?? $achievements->last();

        return view('dashboard.siswa', compact(
            'user',
            'rayon',
            'rayonPoints',
            'rayonStudentCount',
            'rayonRank',
            'totalRayons',
            'latestTransaction',
            'unlockedAchievements',
            'nextAchievement',
        ));
    }

    private function pembimbingDashboard(User $user)
    {
        $rankedRayons = Rayon::rankedWithPoints();
        $totalRayons = $rankedRayons->count();
        $rankedRayon = $user->rayon_id
            ? $rankedRayons->firstWhere('id', $user->rayon_id)
            : null;

        $rayon = $rankedRayon ?? $user->rayon?->load(['pembimbing', 'students']);
        $rayonRank = $rankedRayon
            ? ($rankedRayons->search(fn (Rayon $r) => $r->id === $rankedRayon->id) + 1)
            : 1;

        $rayonPoints = $rankedRayon ? $rankedRayon->collectivePoints() : 0;
        $rayonStudentCount = $rayon ? $rayon->students->count() : 0;

        $recentTransactions = $rayon
            ? WasteTransaction::active()
                ->with(['student', 'wasteCategory'])
                ->where('rayon_id', $rayon->id)
                ->latest('deposited_at')
                ->latest('id')
                ->limit(5)
                ->get()
            : collect();

        return view('dashboard.pembimbing', compact(
            'user',
            'rayon',
            'rayonPoints',
            'rayonStudentCount',
            'rayonRank',
            'totalRayons',
            'recentTransactions',
        ));
    }

    private function petugasDashboard(User $user)
    {
        $todayCount = WasteTransaction::active()->whereDate('deposited_at', today())->count();
        $totalTransactions = WasteTransaction::active()->count();
        $lowStockCount = InventoryItem::whereColumn('stock', '<', 'minimum_stock')->count();
        $recentMutationsCount = InventoryMutation::whereDate('mutated_at', today())->count();

        $recentTransactions = WasteTransaction::active()
            ->with(['student.rombel', 'rayon', 'wasteCategory'])
            ->latest('deposited_at')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard.petugas', compact(
            'user',
            'todayCount',
            'totalTransactions',
            'lowStockCount',
            'recentMutationsCount',
            'recentTransactions',
        ));
    }

    private function adminDashboard(User $user)
    {
        $activeTransactions = WasteTransaction::active()->with('wasteCategory')->get();
        $totalKg = (float) $activeTransactions
            ->filter(fn (WasteTransaction $tx) => ($tx->wasteCategory?->unit ?? 'kg') === 'kg')
            ->sum('weight');
        $totalLiter = (float) $activeTransactions
            ->filter(fn (WasteTransaction $tx) => ($tx->wasteCategory?->unit ?? 'kg') === 'liter')
            ->sum('weight');
        $totalPoints = (int) $activeTransactions->sum('points');
        $totalCarbon = (float) $activeTransactions->sum('carbon');
        $contributingStudents = $activeTransactions->pluck('student_id')->unique()->count();
        $activeRayonsCount = Rayon::count();

        $chartReference = now();

        $monthTransactions = WasteTransaction::active()
            ->whereYear('deposited_at', $chartReference->year)
            ->whereMonth('deposited_at', $chartReference->month)
            ->get();

        $monthCarbon = (float) $monthTransactions->sum('carbon');

        $buckets = [
            ['label' => '01–04', 'start' => 1, 'end' => 4],
            ['label' => '05–08', 'start' => 5, 'end' => 8],
            ['label' => '09–12', 'start' => 9, 'end' => 12],
            ['label' => '13–16', 'start' => 13, 'end' => 16],
            ['label' => '17–20', 'start' => 17, 'end' => 20],
            ['label' => '21–31', 'start' => 21, 'end' => 31],
        ];

        $bucketWeights = collect($buckets)->map(function (array $bucket) use ($monthTransactions) {
            return (float) $monthTransactions
                ->filter(fn (WasteTransaction $tx) => $tx->deposited_at->day >= $bucket['start'] && $tx->deposited_at->day <= $bucket['end'])
                ->sum('weight');
        });

        $latestNonZeroIndex = $bucketWeights->filter(fn (float $w) => $w > 0)->keys()->last();
        $currentDayIndex = collect($buckets)->search(
            fn (array $bucket) => $chartReference->day >= $bucket['start'] && $chartReference->day <= $bucket['end']
        );
        $highlightIndex = $latestNonZeroIndex ?? ($currentDayIndex !== false ? $currentDayIndex : 0);

        $chartBars = collect($buckets)->map(function (array $bucket, int $index) use ($bucketWeights, $highlightIndex) {
            return [
                'label' => $bucket['label'],
                'weight' => $bucketWeights[$index],
                'is_latest' => $index === $highlightIndex,
            ];
        });

        $maxBarWeight = max((float) $chartBars->max('weight'), 1.0);

        $recentTransactions = WasteTransaction::active()
            ->with(['student', 'wasteCategory'])
            ->latest('deposited_at')
            ->latest('id')
            ->limit(3)
            ->get();

        $topRayons = Rayon::rankedWithPoints()
            ->take(3)
            ->map(fn (Rayon $r) => [
                'rayon' => $r,
                'points' => $r->collectivePoints(),
            ])
            ->values();

        return view('dashboard.admin', compact(
            'user',
            'totalKg',
            'totalLiter',
            'totalPoints',
            'totalCarbon',
            'monthCarbon',
            'contributingStudents',
            'activeRayonsCount',
            'chartReference',
            'chartBars',
            'maxBarWeight',
            'recentTransactions',
            'topRayons',
        ));
    }
}
