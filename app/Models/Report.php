<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $guarded = ['id']; // Allow mass assignment selain ID

    protected $casts = [
        'transaction_date' => 'datetime', // Ubah jadi datetime biar bisa diformat
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class);
    }
}
