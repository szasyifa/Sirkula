<?php

namespace App\Http\Controllers;

use App\Models\EcoLedger;
use App\Models\User;
use App\Models\WasteTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EcoLedgerController extends Controller
{
    public function index(Request $request)
    {
        return view('eco-ledgers.index', $this->buildLedgerData($request));
    }

    /**
     * Download an individual student's Eco Ledger & deposit report as PDF.
     */
    public function exportPdf(Request $request)
    {
        $data = $this->buildLedgerData($request, strictSelection: true);
        $selectedUser = $data['selectedUser'];

        if (! $selectedUser) {
            abort(404);
        }

        $selectedUser->load(['rayon.pembimbing', 'rombel']);

        $activeTransactions = $selectedUser->wasteTransactions()
            ->active()
            ->with(['wasteCategory', 'officer'])
            ->latest('deposited_at')
            ->latest('id')
            ->get();

        $totalKg = (float) $activeTransactions
            ->filter(fn (WasteTransaction $tx) => ($tx->wasteCategory?->unit ?? 'kg') === 'kg')
            ->sum('weight');
        $totalLiter = (float) $activeTransactions
            ->filter(fn (WasteTransaction $tx) => ($tx->wasteCategory?->unit ?? 'kg') === 'liter')
            ->sum('weight');
        $totalCarbon = (float) $activeTransactions->sum('carbon');

        $categoryBreakdown = $activeTransactions
            ->groupBy('waste_category_id')
            ->map(function ($group) {
                $category = $group->first()?->wasteCategory;

                return [
                    'name' => $category?->name ?? 'Lainnya',
                    'unit' => $category?->unit ?? 'kg',
                    'count' => $group->count(),
                    'weight' => (float) $group->sum('weight'),
                    'points' => (int) $group->sum('points'),
                    'carbon' => (float) $group->sum('carbon'),
                ];
            })
            ->sortByDesc('points')
            ->values();

        $slug = Str::slug($selectedUser->name);

        return Pdf::loadView('eco-ledgers.pdf', [
            'selectedUser' => $selectedUser,
            'ledgers' => $data['ledgers'],
            'activeTransactions' => $activeTransactions,
            'categoryBreakdown' => $categoryBreakdown,
            'totalKg' => $totalKg,
            'totalLiter' => $totalLiter,
            'totalCarbon' => $totalCarbon,
            'printedBy' => $request->user()->name,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'portrait')
            ->download("laporan-murid-{$slug}.pdf");
    }

    private function buildLedgerData(Request $request, bool $strictSelection = false): array
    {
        $authUser = $request->user();
        $requestedUserId = $request->query('user_id');

        if ($authUser->role === 'siswa') {
            if ($strictSelection && $requestedUserId !== null && (int) $requestedUserId !== $authUser->id) {
                abort(403);
            }

            $selectedUser = $authUser->load(['rayon', 'rombel']);
            $selectableStudents = collect();
        } elseif ($authUser->role === 'pembimbing') {
            $selectableStudents = User::with(['rayon', 'rombel'])
                ->where('role', 'siswa')
                ->where('rayon_id', $authUser->rayon_id)
                ->orderByDesc('total_points')
                ->orderBy('name')
                ->get();

            if ($strictSelection && $requestedUserId !== null) {
                $selectedUser = $selectableStudents->firstWhere('id', (int) $requestedUserId);
                if (! $selectedUser) {
                    abort(403);
                }
            } else {
                $selectedUser = $selectableStudents->firstWhere('id', (int) $requestedUserId)
                    ?? $selectableStudents->first();
            }
        } else {
            $selectableStudents = User::with(['rayon', 'rombel'])
                ->where('role', 'siswa')
                ->orderByDesc('total_points')
                ->orderBy('name')
                ->get();

            if ($strictSelection && $requestedUserId !== null) {
                $selectedUser = $selectableStudents->firstWhere('id', (int) $requestedUserId);
                if (! $selectedUser) {
                    abort(404);
                }
            } else {
                $selectedUser = $selectableStudents->firstWhere('id', (int) $requestedUserId)
                    ?? $selectableStudents->first();
            }
        }

        $ledgers = $selectedUser
            ? EcoLedger::with('wasteTransaction.wasteCategory')
                ->where('user_id', $selectedUser->id)
                ->latest('created_at')
                ->latest('id')
                ->get()
            : collect();

        $latestLedger = $ledgers->first();
        $lastPoints = $latestLedger?->points ?? 0;
        $previousBalance = $selectedUser ? ($selectedUser->total_points - $lastPoints) : 0;

        return compact(
            'selectedUser',
            'selectableStudents',
            'ledgers',
            'latestLedger',
            'lastPoints',
            'previousBalance',
        );
    }
}
