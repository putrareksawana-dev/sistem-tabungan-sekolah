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
        Schema::create('nasabah_mutations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nasabah_id')->constrained()->cascadeOnDelete();
            
            // Dari Cabang Mana -> Ke Cabang Mana
            $table->foreignId('from_branch_id')->constrained('branches'); 
            $table->foreignId('to_branch_id')->constrained('branches');
            
            // Siapa yang minta (TU)
            $table->foreignId('requested_by')->constrained('users'); 
            
            // Alasan pindah
            $table->text('reason'); 

            // Status Tiket: Menunggu, Disetujui, Ditolak
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            
            // Jejak Audit (Siapa yang setujui & kapan)
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nasabah_mutations');
    }
};
