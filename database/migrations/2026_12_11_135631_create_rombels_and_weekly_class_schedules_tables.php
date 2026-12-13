<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rombels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('rombel_id')->nullable()->after('rayon_id')->constrained('rombels')->nullOnDelete();
        });

        Schema::rename('weekly_rayon_schedules', 'weekly_rayon_schedules_legacy');

        Schema::create('weekly_rombel_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('day_of_week');
            $table->enum('week_type', ['ganjil', 'genap']);
            $table->foreignId('rombel_id')->constrained('rombels')->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['day_of_week', 'week_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('weekly_rombel_schedules');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rombel_id');
        });

        Schema::dropIfExists('rombels');

        if (Schema::hasTable('weekly_rayon_schedules_legacy')) {
            Schema::rename('weekly_rayon_schedules_legacy', 'weekly_rayon_schedules');
        }

        Schema::enableForeignKeyConstraints();
    }
};
