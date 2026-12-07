<?php

namespace App\Http\Controllers;

use App\Models\Rayon;
use App\Models\WasteTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display the impact report page for administrators.
     */
    public function index(Request $request)
    {
        return view('reports.index', $this->buildReportData($request));
    }

    /**
     * Aggregate summary metrics, rayon contributions, and category breakdowns.
     */
    private function buildReportData(Request $request): array
    {
        $months = WasteTransaction::availableMonths();
        $month = (string) $request->query('month', $months->first() ?? 'all');

        if ($month !== 'all' && ! $months->contains($month)) {
            $month = $months->first() ?? 'all';
        }

        $transactions = WasteTransaction::active()
            ->with('wasteCategory')
            ->forMonth($month)
            ->get();

        $totalKg = (float) $transactions
            ->filter(fn (WasteTransaction $tx) => ($tx->wasteCategory?->unit ?? 'kg') === 'kg')
            ->sum('weight');
        $totalLiter = (float) $transactions
            ->filter(fn (WasteTransaction $tx) => ($tx->wasteCategory?->unit ?? 'kg') === 'liter')
            ->sum('weight');
        $totalPoints = (int) $transactions->sum('points');
        $totalCarbon = (float) $transactions->sum('carbon');
        $transactionCount = $transactions->count();
        $contributingStudents = $transactions->pluck('student_id')->unique()->count();
        $divisorPoints = max($totalPoints, 1);

        $rayons = Rayon::with(['pembimbing', 'students'])->get();

        $rayonRows = $rayons->map(function (Rayon $rayon) use ($transactions, $divisorPoints) {
            $rayonTx = $transactions->where('rayon_id', $rayon->id);
            $points = (int) $rayonTx->sum('points');
            $weightKg = (float) $rayonTx
                ->filter(fn (WasteTransaction $tx) => ($tx->wasteCategory?->unit ?? 'kg') === 'kg')
                ->sum('weight');
            $weightLiter = (float) $rayonTx
                ->filter(fn (WasteTransaction $tx) => ($tx->wasteCategory?->unit ?? 'kg') === 'liter')
                ->sum('weight');

            return [
                'rayon' => $rayon,
                'pembimbing' => $rayon->pembimbing?->name ?? '—',
                'student_count' => $rayon->students->count(),
                'transaction_count' => $rayonTx->count(),
                'weight_kg' => $weightKg,
                'weight_liter' => $weightLiter,
                'points' => $points,
                'percentage' => ($points / $divisorPoints) * 100,
            ];
        })->sortByDesc('points')->values();

        $categoryRows = $transactions
            ->groupBy('waste_category_id')
            ->map(function ($group) {
                $category = $group->first()?->wasteCategory;

                return [
                    'name' => $category?->name ?? 'Lainnya',
                    'unit' => $category?->unit ?? 'kg',
                    'transaction_count' => $group->count(),
                    'weight' => (float) $group->sum('weight'),
                    'points' => (int) $group->sum('points'),
                    'carbon' => (float) $group->sum('carbon'),
                ];
            })
            ->sortByDesc('weight')
            ->values();

        $periodLabel = $month === 'all'
            ? 'Semua periode'
            : Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y');

        return compact(
            'months',
            'month',
            'periodLabel',
            'totalKg',
            'totalLiter',
            'totalPoints',
            'totalCarbon',
            'transactionCount',
            'contributingStudents',
            'rayonRows',
            'categoryRows',
        );
    }
}
