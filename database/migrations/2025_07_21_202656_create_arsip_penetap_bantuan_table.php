<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('arsip_penetap_bantuan', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('id_periode', 20);
            $table->foreign('id_periode')->references('id')->on('periode')->onDelete('cascade');
            $table->string('id_korong', 20);  // Korong terkait
            $table->foreign('id_korong')->references('id')->on('korong')->onDelete('cascade');
            $table->string('id_wali_nagari', 20)->nullable();
            $table->foreign('id_wali_nagari')->references('id')->on('users')->onDelete('restrict');
            $table->string('id_wali_korong', 20);
            $table->foreign('id_wali_korong')->references('id')->on('users')->onDelete('restrict');
            $table->string('no_surat', 50)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsip_penetap_bantuan');
    }
};
