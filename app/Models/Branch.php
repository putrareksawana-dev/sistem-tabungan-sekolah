<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Branch extends Model
{
   use HasFactory;

    // Tambahkan ini biar bisa diisi datanya
    protected $guarded = ['id'];
}
