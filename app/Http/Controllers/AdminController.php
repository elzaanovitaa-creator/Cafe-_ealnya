<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\Pesanan;

class AdminController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::sum('total_harga');

        $menus = Menu::all();
        $transaksis = Transaksi::all();

        return view('admin.dashboard', compact(
            'totalMenu',
            'totalTransaksi',
            'totalPendapatan',
            'menus',
            'transaksis'
        ));
    }

public function pesanan()
{
    $pesanans = Pesanan::latest()->get();
    return view('admin.pesanan', compact('pesanans'));
}

}

