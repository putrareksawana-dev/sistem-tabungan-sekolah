<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Withdrawal extends Model
{
    use HasFactory;

    protected $fillable = [
        'nasabah_id',
        'amount',
        'description',
        'proof_image', // <--- Jangan lupa didaftarkan
        'pic_id',
    ];

    // Relasi ke Siswa
    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class);
    }

    // Relasi ke User (TU)
    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_id');
    }
}