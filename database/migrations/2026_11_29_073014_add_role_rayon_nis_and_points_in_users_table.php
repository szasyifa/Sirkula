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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'petugas', 'pembimbing', 'siswa'])->default('siswa');
            $table->string('nis')->nullable()->unique();
            $table->foreignId('rayon_id')->nullable()->constrained('rayons')->onDelete('set null');
            $table->integer('total_points')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rayon_id');
            $table->dropUnique(['nis']);
            $table->dropColumn(['role', 'nis', 'total_points']);
        });
    }
};
