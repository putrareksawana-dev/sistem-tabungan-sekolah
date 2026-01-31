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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained(); // Siapa yang lapor
            $table->foreignId('branch_id')->constrained(); // Dari cabang mana
            $table->decimal('amount', 15, 2); // Nominal uang (15 digit, 2 desimal)
            $table->text('description'); // Keterangan laporan
            $table->string('proof_image'); // Menyimpan ALAMAT file gambar
            $table->timestamp('transaction_date'); // Waktu input otomatis
            $table->enum('status', ['pending', 'approved'])->default('pending'); // Status Approval
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
