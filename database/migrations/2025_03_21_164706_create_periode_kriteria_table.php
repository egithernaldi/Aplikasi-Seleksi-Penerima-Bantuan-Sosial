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
        Schema::create('periode_kriteria', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('id_periode', 20)->nullable();
            $table->foreign('id_periode')->references('id')->on('periode')->onDelete('cascade')->onUpdate('cascade');
            $table->string('id_kriteria', 20)->nullable();
            $table->foreign('id_kriteria')->references('id')->on('kriteria')->onDelete('restrict')->onUpdate('cascade');
            $table->string('bobot',10); // Bobot dapat berbeda untuk setiap periode
            $table->string('kode_kriteria', 5);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_kriteria');
    }
};
