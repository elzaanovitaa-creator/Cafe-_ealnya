<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Cafe Ealnya</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
        form {
            background: #fff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 6px 0;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #6f4e37;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #56392d;
        }
        .menu-list {
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            width: 400px;
            margin: auto;
        }
        .menu-item {
            border-bottom: 1px solid #ddd;
            padding: 5px 0;
        }
    </style>
</head>
<body>

<h2>Menu Cafe Ealnya</h2>

<form method="POST" action="/menu">
    @csrf
    <input type="text" name="nama_menu" placeholder="Nama Menu" required>
    <input type="text" name="kategori" placeholder="Kategori (Makanan/Minuman)" required>
    <input type="number" name="harga" placeholder="Harga" required>
    <input type="number" name="stok" placeholder="Stok" required>
    <button type="submit">Simpan Menu</button>
</form>

<div class="menu-list">
    <h3>Daftar Menu</h3>

    @foreach($menus as $menu)
        <div class="menu-item">
            <strong>{{ $menu->nama_menu }}</strong><br>
            Kategori: {{ $menu->kategori }}<br>
            Harga: Rp{{ number_format($menu->harga) }}<br>
            Stok: {{ $menu->stok }}
        </div>
    @endforeach

    @if($menus->isEmpty())
        <p>Belum ada menu.</p>
    @endif
</div>

</body>
</html>
