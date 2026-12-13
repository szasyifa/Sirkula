<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\InventoryMutation;
use App\Models\Rayon;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryMutationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (! $request->user()->hasOperationalAccess()) {
            abort(403);
        }

        $type = $request->query('type', 'all');
        if (! in_array($type, ['all', 'masuk', 'keluar'], true)) {
            $type = 'all';
        }

        $query = InventoryMutation::with(['item', 'rayon', 'officer'])
            ->latest('mutated_at')
            ->latest('id');

        if ($type !== 'all') {
            $query->where('type', $type);
        }

        $mutations = $query->paginate(10)->withQueryString();
        $latestMutation = InventoryMutation::with(['item', 'rayon', 'officer'])
            ->latest('mutated_at')
            ->latest('id')
            ->first();

        return view('inventory-mutations.index', compact('mutations', 'type', 'latestMutation'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        if (! $request->user()->hasOperationalAccess()) {
            abort(403);
        }

        $type = $request->query('type', 'keluar');
        if (! in_array($type, ['masuk', 'keluar'], true)) {
            $type = 'keluar';
        }

        $selectedItemId = $request->query('item_id');
        $items = InventoryItem::orderBy('id')->get();
        $rayons = Rayon::orderBy('name')->get();

        return view('inventory-mutations.create', compact('items', 'rayons', 'type', 'selectedItemId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (! $request->user()->hasOperationalAccess()) {
            abort(403);
        }

        $validated = $request->validate([
            'type' => ['required', 'in:masuk,keluar'],
            'inventory_item_id' => ['required', 'exists:inventory_items,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'rayon_id' => ['nullable', 'exists:rayons,id'],
            'mutated_at' => ['required', 'date', 'before_or_equal:'.now()->endOfDay()->format('Y-m-d H:i:s')],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['type'] === 'keluar' && empty($validated['rayon_id'])) {
            throw ValidationException::withMessages([
                'rayon_id' => 'Rayon tujuan wajib dipilih untuk barang keluar.',
            ]);
        }

        $mutation = DB::transaction(function () use ($validated, $request) {
            $item = InventoryItem::lockForUpdate()->findOrFail($validated['inventory_item_id']);
            $qty = (int) $validated['quantity'];
            $stockBefore = (int) $item->stock;

            if ($validated['type'] === 'keluar' && $qty > $stockBefore) {
                throw ValidationException::withMessages([
                    'quantity' => 'Barang keluar tidak boleh melebihi stok yang tersedia ('.$stockBefore.' '.$item->unit.').',
                ]);
            }

            $stockAfter = $validated['type'] === 'masuk'
                ? $stockBefore + $qty
                : $stockBefore - $qty;

            $item->update(['stock' => $stockAfter]);

            $mutatedAt = Carbon::parse($validated['mutated_at']);
            if ($mutatedAt->format('H:i:s') === '00:00:00') {
                $mutatedAt->setTimeFromTimeString(now()->format('H:i:s'));
            }

            return InventoryMutation::create([
                'inventory_item_id' => $item->id,
                'type' => $validated['type'],
                'quantity' => $qty,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'rayon_id' => $validated['type'] === 'keluar' ? $validated['rayon_id'] : null,
                'officer_id' => $request->user()->id,
                'mutated_at' => $mutatedAt,
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()->route('inventory-mutations.show', $mutation);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, InventoryMutation $inventoryMutation)
    {
        if (! $request->user()->hasOperationalAccess()) {
            abort(403);
        }

        $inventoryMutation->load(['item', 'rayon', 'officer']);

        return view('inventory-mutations.show', compact('inventoryMutation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InventoryMutation $inventoryMutation)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InventoryMutation $inventoryMutation)
    {
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InventoryMutation $inventoryMutation)
    {
        abort(404);
    }
}
