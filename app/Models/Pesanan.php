<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    // NAMA TABEL (AMAN BIAR GA ERROR)
    protected $table = 'pesanans';

    // FIELD YANG BOLEH DI-INSERT
    protected $fillable = [
        'nama_menu',
        'qty',
        'harga',
        'total'
    ];
}

