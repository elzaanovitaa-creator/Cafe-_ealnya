<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class CheckoutController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::where('status', 'pending')->get();
        $totalBayar = $pesanans->sum('total');

        return view('checkout', compact('pesanans', 'totalBayar'));
    }

    public function proses()
    {
        Pesanan::where('status', 'pending')
            ->update(['status' => 'menunggu_verifikasi']);

        return redirect('/')->with('success', 'Pesanan menunggu verifikasi pembayaran');
    }
}
