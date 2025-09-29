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
        Schema::create('warga', function (Blueprint $table) {
            $table->string('nik', 20)->primary();
            $table->string('no_kk', 20)->unique();
            $table->string('nama', 30);
            $table->string('alamat', 30);
            $table->string('id_korong', 20)->nullable();
            $table->foreign('id_korong')->references('id')->on('korong')->onDelete('set null')->onUpdate('cascade');
            $table->string('foto', 50)->nullable();
            $table->enum('jekel', ['laki-laki', 'perempuan']);
            $table->date('tgl_lahir');
            $table->string('tmp_lahir');
            $table->string('telepon', 15);
            $table->enum('status', ['ada', 'meninggal', 'pindah'])->default('ada');
            $table->timestamps();
        });

        // Menambahkan dummy data
        $this->seedDummyData();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warga');
    }

    /**
     * Seed dummy data into the warga table.
     */
    private function seedDummyData()
    {
        $data = [];
        for ($i = 1; $i <= 50; $i++) {
            $data[] = [
                'nik' => '123456789' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'no_kk' => '987654321' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama' => 'Warga ' . $i,
                'alamat' => 'Alamat ' . $i,
                'id_korong' => rand(1, 5), // Mengacak id_korong antara 1 dan 5
                'foto' => null,
                'jekel' => $i % 2 == 0 ? 'perempuan' : 'laki-laki',
                'tgl_lahir' => now()->subYears(rand(18, 60))->toDateString(),
                'tmp_lahir' => 'Kota ' . $i,
                'telepon' => '081234567' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('warga')->insert($data);
    }
};
