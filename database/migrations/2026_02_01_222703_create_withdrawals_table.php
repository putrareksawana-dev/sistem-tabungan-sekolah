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
        Schema::create('withdrawals', function (Blueprint $table) {
           $table->id();
            $table->foreignId('nasabah_id')->constrained('nasabahs')->cascadeOnDelete();
            $table->decimal('amount', 15, 2); // Jumlah uang
            $table->string('description'); // Keperluan
            $table->string('proof_image'); // Foto Surat/Bukti (WAJIB)
            $table->foreignId('pic_id')->constrained('users'); // Siapa TU yang input (Tanggung Jawab)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
