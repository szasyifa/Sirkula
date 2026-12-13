<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\User;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index(Request $request)
    {
        $authUser = $request->user();

        if ($authUser->role === 'siswa') {
            $selectedUser = $authUser->load(['rayon', 'rombel']);
            $selectableStudents = collect();
        } elseif ($authUser->role === 'pembimbing') {
            $selectableStudents = User::with(['rayon', 'rombel'])
                ->where('role', 'siswa')
                ->where('rayon_id', $authUser->rayon_id)
                ->orderByDesc('total_points')
                ->orderBy('name')
                ->get();

            $selectedUser = $selectableStudents->firstWhere('id', (int) $request->query('user_id'))
                ?? $selectableStudents->first();
        } else {
            $selectableStudents = User::with(['rayon', 'rombel'])
                ->where('role', 'siswa')
                ->orderByDesc('total_points')
                ->orderBy('name')
                ->get();

            $selectedUser = $selectableStudents->firstWhere('id', (int) $request->query('user_id'))
                ?? $selectableStudents->first();
        }

        $achievements = Achievement::orderBy('required_points')->get();
        $unlockedMap = $selectedUser
            ? $selectedUser->userAchievements()->get()->keyBy('achievement_id')
            : collect();

        $unlockedCount = $unlockedMap->count();
        $totalCount = $achievements->count();

        return view('achievements.index', compact(
            'selectedUser',
            'selectableStudents',
            'achievements',
            'unlockedMap',
            'unlockedCount',
            'totalCount',
        ));
    }
}
