<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('korong', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('nama_korong', 30)->unique();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Menambahkan data korong
        $this->seedDummyData();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('korong');
    }

    /**
     * Seed dummy data into the korong table.
     */
    private function seedDummyData()
    {
        $data = [
            ['id' => '1', 'nama_korong' => 'Palapa Saiyo I', 'keterangan' => null],
            ['id' => '2', 'nama_korong' => 'Palapa Saiyo II', 'keterangan' => null],
            ['id' => '3', 'nama_korong' => 'Kabun', 'keterangan' => null],
            ['id' => '4', 'nama_korong' => 'Gunuang Kanter', 'keterangan' => null],
            ['id' => '5', 'nama_korong' => 'Kayu Kapua', 'keterangan' => null],
        ];

        DB::table('korong')->insert($data);
    }
};