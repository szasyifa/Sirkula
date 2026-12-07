<?php

namespace App\Http\Controllers;

use App\Models\Rayon;
use Illuminate\Http\Request;

class RayonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rayons = Rayon::rankedWithPoints()
            ->map(function (Rayon $rayon) {
                return [
                    'rayon' => $rayon,
                    'points' => $rayon->collectivePoints(),
                    'student_count' => $rayon->students->count(),
                    'pembimbing_name' => $rayon->pembimbing?->name ?? '—',
                ];
            })
            ->values();

        $totalCollectivePoints = (int) $rayons->sum('points');
        $topRayon = $rayons->first();
        $maxPoints = max($topRayon['points'] ?? 1, 1);

        return view('rayons.index', compact('rayons', 'totalCollectivePoints', 'topRayon', 'maxPoints'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Rayon $rayon)
    {
        $user = $request->user();

        if ($user->role === 'siswa') {
            abort(403);
        }

        if ($user->role === 'pembimbing' && $rayon->id !== $user->rayon_id) {
            abort(403);
        }

        $rankedRayons = Rayon::rankedWithPoints();
        $totalRayons = $rankedRayons->count();
        $rankedRayon = $rankedRayons->firstWhere('id', $rayon->id);
        $rank = $rankedRayon
            ? ($rankedRayons->search(fn (Rayon $r) => $r->id === $rayon->id) + 1)
            : 1;

        $rayon->load(['pembimbing']);

        $students = $rayon->students()
            ->with(['wasteTransactions' => fn ($q) => $q->active()->with('wasteCategory')->latest('deposited_at')->latest('id')])
            ->orderByDesc('total_points')
            ->orderBy('name')
            ->get();

        $collectivePoints = $rankedRayon ? $rankedRayon->collectivePoints() : $rayon->collectivePoints();

        return view('rayons.show', compact('rayon', 'rank', 'totalRayons', 'students', 'collectivePoints'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rayon $rayon)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rayon $rayon)
    {
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rayon $rayon)
    {
        abort(404);
    }
}
