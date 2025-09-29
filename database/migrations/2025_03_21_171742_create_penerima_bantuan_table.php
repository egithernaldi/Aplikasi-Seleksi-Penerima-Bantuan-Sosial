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
        Schema::create('penerima_bantuan', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('id_kandidat', 20)->nullable()->unique();
            $table->foreign('id_kandidat')->references('id')->on('kandidat_penerima')->onDelete('cascade')->onUpdate('cascade');
            $table->decimal('nilai_saw', 10, 4);
            $table->decimal('nilai_topsis', 10, 4);
            $table->decimal('nilai_maut', 10, 4);
            
            // Nilai gabungan setelah pembobotan
            $table->decimal('nilai_gabungan', 10, 4);
            $table->string('ranking', 5);
            $table->string('status_rekomendasi', 25);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerima_bantuan');
    }
};