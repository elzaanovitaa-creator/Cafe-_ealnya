<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            text-align: left;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-top: 10px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 25px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        .btn:hover {
            background-color: #43a047;
        }

        .empty {
            text-align: center;
            color: #999;
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🧾 Ringkasan Pesanan</h2>

    <table>
        <tr>
            <th>Menu</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>

        @forelse ($pesanans as $p)
        <tr>
            <td>{{ $p->menu->nama_menu ?? '-' }}</td>
            <td>{{ $p->qty }}</td>
            <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="empty">Tidak ada pesanan</td>
        </tr>
        @endforelse
    </table>

    <div class="total">
        Total Bayar: Rp {{ number_format($totalBayar, 0, ',', '.') }}
    </div>

    <a href="{{ route('checkout.metode') }}" class="btn">
        Lanjut Pilih Metode Pembayaran
    </a>
</div>

</body>
</html>
