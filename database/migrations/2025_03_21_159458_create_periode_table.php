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
        Schema::create('periode', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('nama_periode',30);
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->string('kuota',5);
            $table->text('keterangan')->nullable();
            $table->string('status', 50);
            $table->string('id_bantuan', 20)->nullable();
            $table->foreign('id_bantuan')->references('id')->on('bantuan')->onDelete('cascade')->onUpdate('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode');
    }
};
