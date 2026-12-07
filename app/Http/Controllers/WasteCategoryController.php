<?php

namespace App\Http\Controllers;

use App\Models\InventoryCategory;
use App\Models\WasteCategory;
use Illuminate\Http\Request;

class WasteCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $wasteCategories = WasteCategory::withCount('wasteTransactions')->orderBy('id')->get();
        $inventoryCategories = InventoryCategory::withCount('items')->orderBy('id')->get();

        $selectedCategory = $wasteCategories->firstWhere('id', (int) $request->query('edit'))
            ?? $wasteCategories->first();

        return view('categories.index', compact(
            'wasteCategories',
            'inventoryCategories',
            'selectedCategory',
        ));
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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:20'],
            'points_per_kg' => ['required', 'integer', 'min:1', 'max:100000'],
            'carbon_factor' => ['required', 'numeric', 'min:0', 'max:9999.99'],
        ]);

        $category = WasteCategory::create($validated);

        return redirect()->route('waste-categories.index', ['edit' => $category->id])
            ->with('waste_category_status', $category->name.' berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(WasteCategory $wasteCategory)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WasteCategory $wasteCategory)
    {
        return redirect()->route('waste-categories.index', ['edit' => $wasteCategory->id]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WasteCategory $wasteCategory)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:20'],
            'points_per_kg' => ['required', 'integer', 'min:1', 'max:100000'],
            'carbon_factor' => ['required', 'numeric', 'min:0', 'max:9999.99'],
        ]);

        $wasteCategory->update($validated);

        return redirect()->route('waste-categories.index', ['edit' => $wasteCategory->id])
            ->with('waste_category_status', 'Perubahan kategori '.$wasteCategory->name.' berhasil disimpan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WasteCategory $wasteCategory)
    {
        if ($wasteCategory->wasteTransactions()->exists()) {
            return redirect()->route('waste-categories.index', ['edit' => $wasteCategory->id])
                ->withErrors(['waste_category' => 'Kategori yang digunakan tidak dapat dihapus.']);
        }

        $wasteCategory->delete();

        return redirect()->route('waste-categories.index')
            ->with('waste_category_status', 'Kategori sampah berhasil dihapus.');
    }
}
