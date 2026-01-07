<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);
        $total = 0;

        foreach ($keranjang as $row) {
            $total += (int)$row['subtotal'];
        }

        return view('customer.pesanan', compact('keranjang', 'total'));
    }

    // ✅ tambah pesanan: stok berkurang + tetap di halaman customer (redirect back)
    public function tambah(Request $request, $id)
    {
        $qty = max(1, (int) $request->input('qty', 1));

        DB::transaction(function () use ($id, $qty) {
            $menu = Menu::lockForUpdate()->findOrFail($id);

            // kalau stok kurang, jangan minus
            if ((int)$menu->stok < $qty) {
                abort(400, 'Stok tidak cukup');
            }

            // kurangi stok di DB
            $menu->decrement('stok', $qty);

            // simpan ke session keranjang
            $keranjang = session('keranjang', []);

            if (!isset($keranjang[$id])) {
                $keranjang[$id] = [
                    'id' => $menu->id,
                    'nama' => $menu->nama_menu ?? $menu->nama,
                    'harga' => (int) $menu->harga,
                    'qty' => 0,
                    'subtotal' => 0,
                ];
            }

            $keranjang[$id]['qty'] += $qty;
            $keranjang[$id]['subtotal'] = $keranjang[$id]['qty'] * $keranjang[$id]['harga'];

            session(['keranjang' => $keranjang]);
        });

        return back()->with('success', 'Pesanan masuk keranjang!');
    }

    // ✅ hapus 1 item dari keranjang + balikin stok
    public function hapus($id)
    {
        DB::transaction(function () use ($id) {
            $keranjang = session('keranjang', []);
            if (!isset($keranjang[$id])) return;

            $qty = (int) $keranjang[$id]['qty'];

            $menu = Menu::lockForUpdate()->find($id);
            if ($menu) {
                $menu->increment('stok', $qty);
            }

            unset($keranjang[$id]);
            session(['keranjang' => $keranjang]);
        });

        return back()->with('success', 'Item dihapus.');
    }

    // ✅ kosongkan keranjang + balikin semua stok
    public function clear()
    {
        DB::transaction(function () {
            $keranjang = session('keranjang', []);

            foreach ($keranjang as $row) {
                $id = $row['id'];
                $qty = (int) $row['qty'];

                $menu = Menu::lockForUpdate()->find($id);
                if ($menu) {
                    $menu->increment('stok', $qty);
                }
            }

            session()->forget('keranjang');
        });

        return back()->with('success', 'Keranjang dikosongkan.');
    }

    public function checkout()
    {
        $keranjang = session('keranjang', []);
        $total = 0;

        foreach ($keranjang as $row) {
            $total += (int)$row['subtotal'];
        }

        return view('customer.checkout', compact('keranjang', 'total'));
    }

    // sederhana dulu (biar gak error)
    public function prosesCheckout(Request $request)
    {
        // nanti kalau mau, kamu bisa simpan ke tabel pesanan
        session()->forget('keranjang');
        return redirect('/customer')->with('success', 'Checkout berhasil!');
    }
}