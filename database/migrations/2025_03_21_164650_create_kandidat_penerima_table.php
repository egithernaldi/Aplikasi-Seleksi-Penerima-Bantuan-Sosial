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
        Schema::create('kandidat_penerima', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('nik', 20);
            $table->foreign('nik')->references('nik')->on('warga')->onDelete('cascade')->onUpdate('cascade');
            $table->string('id_periode', 20)->nullable();
            $table->foreign('id_periode')->references('id')->on('periode')->onDelete('cascade')->onUpdate('cascade');
            $table->string('status', 10);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kandidat_penerima');
    }
};
