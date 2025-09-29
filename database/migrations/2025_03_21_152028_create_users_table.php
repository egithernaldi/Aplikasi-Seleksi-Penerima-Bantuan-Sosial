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
        Schema::create('users', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->string('nama', 20);
            $table->string('email', 30)->unique();
            $table->string('password', 255); // Pastikan panjang cukup untuk bcrypt
            $table->enum('role', ['Sekretaris Nagari', 'Wali Nagari', 'Wali Korong', 'Kasi Kesejahteraan']);
            $table->string('id_korong', 20)->nullable(); // Hanya definisikan sekali
            $table->foreign('id_korong')->references('id')->on('korong')->onDelete('set null')->onUpdate('cascade');
            $table->string('foto', 100)->nullable();
            $table->string('ttd', 100)->nullable();
            $table->string('telepon', 15);
            $table->string('alamat', 30);
            $table->string('theme')->default('light');
            $table->string('status');
            $table->rememberToken();
            $table->timestamps();
        });

        // Menambahkan data dummy untuk table users sebanyak 2 buah dengan perbaikan
        DB::table('users')->insert([
            ['id' => '1', 'nama' => 'Sekretaris Nagari', 'email' => 'sekre@example.com', 'password' => bcrypt('123'), 'role' => 'Sekretaris Nagari', 'ttd' => 'content.png', 'telepon' => '085214980760', 'alamat' => 'Padang', 'theme' => 'dark', 'status' => '1'],
            ['id' => '2', 'nama' => 'Wali Nagari', 'email' => 'walinagari@example.com', 'password' => bcrypt('123'), 'role' => 'Wali Nagari', 'ttd' => 'content.png', 'telepon' => '085214980761', 'alamat' => 'Padang', 'theme' => 'light', 'status' => '2'],
        ]);

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
