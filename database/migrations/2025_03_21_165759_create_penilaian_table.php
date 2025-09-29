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
        Schema::create('penilaian', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('id_kandidat', 20)->nullable();
            $table->foreign('id_kandidat')->references('id')->on('kandidat_penerima')->onDelete('cascade')->onUpdate('cascade');
            $table->string('id_periode_kriteria', 20)->nullable();
            $table->foreign('id_periode_kriteria')->references('id')->on('periode_kriteria')->onDelete('cascade')->onUpdate('cascade');
            $table->string('id_subkriteria', 20)->nullable();
            $table->foreign('id_subkriteria')->references('id')->on('sub_kriteria')->onDelete('cascade')->onUpdate('cascade');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['id_kandidat', 'id_periode_kriteria']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
