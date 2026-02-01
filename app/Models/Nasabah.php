<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Withdrawal;

class Nasabah extends Model
{
    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    // Tambahkan Relasi ke Withdrawal
    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    // LOGIKA HITUNG SALDO (Pemasukan - Pengeluaran)
    public function getBalanceAttribute()
    {
        // Uang Masuk (Harus Approved)
        $masuk = $this->reports()->where('status', 'approved')->sum('amount');

        // Uang Keluar (Semua data withdrawal dianggap sah/approved)
        $keluar = $this->withdrawals()->sum('amount');

        return $masuk - $keluar;
    }
}
