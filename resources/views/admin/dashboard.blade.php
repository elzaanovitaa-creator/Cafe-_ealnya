<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Cafe Ealnya</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            flex: 1;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,.1);
        }
        .card h3 {
            margin: 0;
            color: #6f4e37;
        }
        .card p {
            font-size: 24px;
            font-weight: bold;
        }
        .box {
            background: #fff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #6f4e37;
            color: white;
        }
    </style>
</head>
<body>

<h2>Admin Dashboard - Cafe Ealnya</h2>

<!-- GAMBARAN / OVERVIEW -->
<div class="stats">
    <div class="card">
        <h3>Total Menu</h3>
        <p>{{ $totalMenu }}</p>
    </div>
    <div class="card">
        <h3>Total Transaksi</h3>
        <p>{{ $totalTransaksi }}</p>
    </div>
    <div class="card">
        <h3>Total Pendapatan</h3>
        <p>Rp{{ number_format($totalPendapatan) }}</p>
    </div>
</div>

<div class="box">
    <h3>📋 Data Menu</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
        @foreach($menus as $menu)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $menu->nama_menu }}</td>
            <td>{{ $menu->kategori }}</td>
            <td>Rp{{ number_format($menu->harga) }}</td>
            <td>{{ $menu->stok }}</td>
        </tr>
        @endforeach
    </table>
</div>

<div class="box">
    <h3>💳 Data Transaksi</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
        @foreach($transaksis as $trx)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>Rp{{ number_format($trx->total_harga) }}</td>
            <td>{{ $trx->status }}</td>
            <td>{{ $trx->tanggal }}</td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>

