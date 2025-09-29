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
        Schema::create('hasil_maut', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('id_kandidat', 20)->nullable();
            $table->foreign('id_kandidat')->references('id')->on('kandidat_penerima')->onDelete('cascade')->onUpdate('cascade');
            $table->decimal('hasil_akhir', 10, 4);
            
            $table->string('rank', 5);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_maut');
    }
};