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
        Schema::create('kuota_korong', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('id_periode', 20)->nullable();
            $table->foreign('id_periode')->references('id')->on('periode')->onDelete('cascade')->onUpdate('cascade');
            $table->string('id_korong', 20)->nullable();
            $table->foreign('id_korong')->references('id')->on('korong')->onDelete('cascade')->onUpdate('cascade');
            $table->string('jumlah_kuota', 10);
            $table->unique(['id_periode', 'id_korong']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuota_korong');
    }
};
