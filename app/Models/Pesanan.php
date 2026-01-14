<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanans';

    protected $fillable = [
        'menu_id',
        'nama_menu',
        'qty',
        'harga',
        'total',
        'status',
        'metode_pembayaran'
    ];

    // RELASI KE MENU
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
