<?php

use Illuminate\Database\Migrations\Migration; // Menggunakan kelas Migration dari Laravel
use Illuminate\Database\Schema\Blueprint; // Menggunakan kelas Blueprint untuk mendefinisikan struktur tabel
use Illuminate\Support\Facades\Schema; // Menggunakan Schema Facade untuk operasi skema database

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel pengguna
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('name'); // Menyimpan nama pengguna
            $table->string('email')->unique(); // Menyimpan email pengguna
            $table->timestamp('email_verified_at')->nullable(); // Verifikasi email
            $table->string('password'); // Menyimpan password yang sudah di-hash
            $table->enum('role', ['tu', 'auditor', 'owner'])->default('tu'); // Role pengguna
            $table->foreignId('branch_id')->nullable(); // Relasi ke tabel cabang
            $table->rememberToken(); // Token untuk "remember me"
            $table->timestamps(); // Timestamps (created_at & updated_at)
        });
        // Tabel untuk reset password
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary(); // Email pengguna
            $table->string('token'); // Token reset password
            $table->timestamp('created_at')->nullable(); // Waktu pembuatan token
        });
        // Tabel sesi pengguna
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // ID sesi
            $table->foreignId('user_id')->nullable()->index(); // Relasi ke pengguna
            $table->string('ip_address', 45)->nullable(); // Alamat IP pengguna
            $table->text('user_agent')->nullable(); // User agent browser
            $table->longText('payload'); // Data sesi
            $table->integer('last_activity')->index(); // Waktu aktivitas terakhir
        });
    }

    /**
     * Reverse the migrations.
     */

    // Menghapus tabel jika rollback
    public function down(): void
    {
        Schema::dropIfExists('users');  
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
