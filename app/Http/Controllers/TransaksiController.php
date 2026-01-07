<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        return view('order.index');
    }

    public function store(Request $request)
    {
        Transaksi::create([
            'user_id' => auth()->id(),
            'total_harga' => $request->total_harga,
            'status' => 'selesai',
            'tanggal' => now()
        ]);

        return redirect('/menu');
    }
}
