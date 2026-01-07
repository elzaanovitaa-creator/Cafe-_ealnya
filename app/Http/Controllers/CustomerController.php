<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class CustomerController extends Controller
{
    public function index()
    {
        $menus = Menu::query()->orderBy('id', 'desc')->get();

        // ✅ hapus yang aneh (machalatte Rp34 & tiramisu sunday Rp35)
        $menus = $menus->reject(function ($m) {
            $nama = strtolower(trim($m->nama_menu ?? $m->nama ?? ''));
            $harga = (int) ($m->harga ?? 0);

            return ($nama === 'machalatte' && $harga === 34)
                || ($nama === 'tiramisu sunday' && $harga === 35);
        });

        // ✅ hilangin double: group by nama_menu, ambil harga tertinggi
        $menus = $menus
            ->groupBy(fn($m) => strtolower(trim($m->nama_menu ?? $m->nama ?? '')))
            ->map(fn($group) => $group->sortByDesc(fn($m) => (int)($m->harga ?? 0))->first())
            ->values();

        return view('customer.menu', compact('menus'));
    }
}