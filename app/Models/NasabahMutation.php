<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class NasabahMutation extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Relasi ke Nasabah
    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class);
    }

    // Relasi ke Cabang Asal
    public function fromBranch()
    {
        return $this->belongsTo(Branch::class, 'from_branch_id');
    }

    // Relasi ke Cabang Tujuan
    public function toBranch()
    {
        return $this->belongsTo(Branch::class, 'to_branch_id');
    }

    // Relasi ke Pemohon (TU)
    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    // Relasi ke Penyetuju (Auditor) - Opsional jika ingin menampilkan nama auditor nanti
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approveBy($user)
    {
        // 1. Cek Status Dulu (Validasi)
        // Kalau status bukan pending (misal sudah approved/rejected), tolak aksi ini.
        if ($this->status !== 'pending') {
            throw new \Exception('Pengajuan ini sudah diproses sebelumnya.');
        }

        // 2. Mulai Transaksi Database (Safety Box)
        // DB::transaction menjamin: SEMUA BERHASIL atau SEMUA BATAL.
        // Tidak akan ada kejadian "Nasabah pindah tapi status tiket masih pending".
        DB::transaction(function () use ($user) {

            // A. Update Data Asli Nasabah (Pindah Cabang)
            $this->nasabah->update([
                'branch_id' => $this->to_branch_id
            ]);

            // B. Update Status Tiket Permohonan jadi Approved
            $this->update([
                'status' => 'approved',
                'approved_by' => $user->id,
                'approved_at' => now(),
            ]);
        });
    }
}
