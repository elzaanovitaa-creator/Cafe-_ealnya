<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // 1️⃣ Halaman checkout (ringkasan pesanan)
    public function index()
    {
        $pesanans = Pesanan::where('status', 'pending')->get();
        $totalBayar = $pesanans->sum('total');

        return view('checkout.index', compact('pesanans', 'totalBayar'));
    }

    // 2️⃣ Halaman pilih metode pembayaran
    public function metode()
    {
        return view('checkout.metode');
    }

    // 3️⃣ Simpan metode pembayaran
    public function simpanMetode(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required'
        ]);

        Pesanan::where('status', 'pending')
            ->update([
                'metode_pembayaran' => $request->metode_pembayaran,
                'status' => 'menunggu_pembayaran'
            ]);

        return redirect('/checkout/pembayaran');
    }

    // 4️⃣ Halaman pembayaran
    public function pembayaran()
    {
        $pesanans = Pesanan::where('status', 'menunggu_pembayaran')->get();
        $totalBayar = $pesanans->sum('total');

        return view('checkout.pembayaran', compact('pesanans', 'totalBayar'));
    }

    // 5️⃣ Proses pembayaran (selesai)
    public function proses()
    {
        Pesanan::where('status', 'menunggu_pembayaran')
            ->update(['status' => 'menunggu_verifikasi']);

        return redirect('/menu')
            ->with('success', 'Pembayaran berhasil, menunggu verifikasi admin');
    }
}