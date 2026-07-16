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
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained()->cascadeOnDelete();
            $table->foreignId('matakuliah_id')->constrained()->cascadeOnDelete();
            $table->decimal('nilai', 5, 2);
            $table->string('grade', 5)->nullable();
            $table->string('semester'); // Ganjil / Genap
            $table->string('tahun_akademik'); // e.g. 2023/2024
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};
