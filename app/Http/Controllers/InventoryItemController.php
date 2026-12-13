<?php

namespace App\Http\Controllers;

use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\InventoryMutation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (! $request->user()->hasOperationalAccess()) {
            abort(403);
        }

        $items = InventoryItem::with('category')->orderBy('id')->get();
        $categoryCount = InventoryCategory::count();
        $lowStockItems = $items->filter(fn (InventoryItem $item) => $item->stock < $item->minimum_stock)->values();

        $latestMutationDate = InventoryMutation::max('mutated_at');
        $ref = $latestMutationDate ? now()->parse($latestMutationDate) : now();
        $monthlyMutationCount = InventoryMutation::whereYear('mutated_at', $ref->year)
            ->whereMonth('mutated_at', $ref->month)
            ->count();

        return view('inventory-items.index', compact(
            'items',
            'categoryCount',
            'lowStockItems',
            'monthlyMutationCount',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = InventoryCategory::orderBy('name')->get();

        return view('inventory-items.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'inventory_category_id' => ['required', 'exists:inventory_categories,id'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'unit' => ['required', 'string', 'max:50'],
            'minimum_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $item = InventoryItem::create($validated);

            if ((int) $validated['stock'] > 0) {
                InventoryMutation::create([
                    'inventory_item_id' => $item->id,
                    'type' => 'masuk',
                    'quantity' => (int) $validated['stock'],
                    'stock_before' => 0,
                    'stock_after' => (int) $validated['stock'],
                    'rayon_id' => null,
                    'officer_id' => $request->user()->id,
                    'mutated_at' => now(),
                    'note' => 'Stok awal barang baru.',
                ]);
            }
        });

        return redirect()->route('inventory-items.index')
            ->with('status', 'Barang inventaris berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, InventoryItem $inventoryItem)
    {
        if (! $request->user()->hasOperationalAccess()) {
            abort(403);
        }

        $inventoryItem->load([
            'category',
            'mutations' => fn ($q) => $q->with(['rayon', 'officer'])->latest('mutated_at')->latest('id'),
        ]);

        return view('inventory-items.show', compact('inventoryItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InventoryItem $inventoryItem)
    {
        $categories = InventoryCategory::orderBy('name')->get();

        return view('inventory-items.edit', compact('inventoryItem', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InventoryItem $inventoryItem)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'inventory_category_id' => ['required', 'exists:inventory_categories,id'],
            'unit' => ['required', 'string', 'max:50'],
            'minimum_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ]);

        $inventoryItem->update($validated);

        return redirect()->route('inventory-items.show', $inventoryItem)
            ->with('status', 'Detail barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InventoryItem $inventoryItem)
    {
        abort(404);
    }
}
