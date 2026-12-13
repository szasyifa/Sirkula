<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\WeeklyRombelSchedule;
use Illuminate\Http\Request;

class RombelController extends Controller
{
    public function index()
    {
        $rombels = Rombel::withCount('students')->orderBy('name')->get();

        return view('rombels.index', compact('rombels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:rombels,name'],
        ]);

        Rombel::create($validated);

        return redirect()->route('rombels.index')->with('rombel_status', 'Rombel berhasil ditambahkan.');
    }

    public function destroy(Rombel $rombel)
    {
        if ($rombel->students()->exists()) {
            return redirect()->route('rombels.index')->withErrors(['rombel' => 'Rombel yang masih memiliki siswa tidak dapat dihapus.']);
        }

        if (WeeklyRombelSchedule::where('rombel_id', $rombel->id)->exists()) {
            return redirect()->route('rombels.index')->withErrors(['rombel' => 'Rombel yang masih memiliki jadwal tidak dapat dihapus.']);
        }

        $rombel->delete();

        return redirect()->route('rombels.index')->with('rombel_status', 'Rombel berhasil dihapus.');
    }
}
