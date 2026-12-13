<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            DB::table('users')
                ->where('role', 'petugas')
                ->update([
                    'role' => 'guru',
                    'rayon_id' => null,
                    'rombel_id' => null,
                ]);
        }

        if (Schema::hasTable('waste_categories') && Schema::hasTable('waste_transactions')) {
            $usedCategoryIds = DB::table('waste_transactions')
                ->distinct()
                ->pluck('waste_category_id')
                ->all();

            DB::table('waste_categories')
                ->whereNotIn('name', ['Cangkang telur', 'Minyak jelantah'])
                ->when(! empty($usedCategoryIds), fn ($query) => $query->whereNotIn('id', $usedCategoryIds))
                ->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Data normalization migration has no destructive schema changes to reverse.
    }
};
