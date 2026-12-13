<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\WeeklyRombelSchedule;
use Illuminate\Http\Request;

class WeeklyRombelScheduleController extends Controller
{
    public function index()
    {
        $schedules = WeeklyRombelSchedule::with(['rombel', 'guru'])
            ->orderBy('day_of_week')
            ->orderBy('week_type')
            ->get();
        $rombels = Rombel::orderBy('name')->get();
        $todaySchedule = WeeklyRombelSchedule::forDate(today());
        $todayWeekType = today()->isoWeek % 2 === 0 ? 'genap' : 'ganjil';

        return view('weekly-rombel-schedules.index', compact(
            'schedules',
            'rombels',
            'todaySchedule',
            'todayWeekType',
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'week_type' => ['required', 'in:ganjil,genap'],
            'rombel_id' => ['required', 'exists:rombels,id'],
        ]);

        WeeklyRombelSchedule::updateOrCreate(
            [
                'day_of_week' => $validated['day_of_week'],
                'week_type' => $validated['week_type'],
            ],
            [
                'rombel_id' => $validated['rombel_id'],
                'guru_id' => $request->user()->id,
            ]
        );

        return redirect()->route('weekly-rombel-schedules.index')
            ->with('schedule_status', 'Jadwal giliran berhasil disimpan.');
    }

    public function destroy(WeeklyRombelSchedule $weeklyRombelSchedule)
    {
        $weeklyRombelSchedule->delete();

        return redirect()->route('weekly-rombel-schedules.index')
            ->with('schedule_status', 'Jadwal giliran berhasil dihapus.');
    }
}
