<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Pesanan Saya</title>
    <style>
        :root{
            --pink-1:#ffd6e8;
            --pink-3:#ff6fb1;
            --pink-4:#b4006a;
        }
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background: linear-gradient(rgba(255,214,232,.84), rgba(255,214,232,.84)),
                        url('/storage/menu/login.jpg');
            background-size:cover;background-position:center;background-repeat:no-repeat;
            min-height:100vh;
            padding:26px 16px;
        }
        .wrap{max-width:1000px;margin:0 auto;}
        h1{margin:0 0 14px;color:var(--pink-4);}
        .card{
            background: rgba(255,255,255,.93);
            border:1px solid rgba(0,0,0,.06);
            border-radius:16px;
            padding:16px;
            box-shadow:0 18px 45px rgba(0,0,0,.18);
        }
        table{width:100%;border-collapse:collapse;}
        th,td{padding:12px;border-bottom:1px solid rgba(0,0,0,.08);text-align:left;}
        th{color:#333;}
        .right{text-align:right;}
        .btn{
            display:inline-block;
            padding:10px 14px;
            border-radius:12px;
            font-weight:900;
            text-decoration:none;
            border:none;
            cursor:pointer;
        }
        .btn-primary{background:linear-gradient(135deg,var(--pink-3),var(--pink-4));color:#fff;}
        .btn-danger{background:#c62828;color:#fff;}
        .btn-dark{background:#333;color:#fff;}
        .bar{display:flex;gap:10px;justify-content:space-between;align-items:center;margin-top:14px;flex-wrap:wrap;}
        .total{font-weight:900;color:var(--pink-4);font-size:18px;}
        .empty{padding:14px;border:1px dashed rgba(180,0,106,.35);border-radius:14px;color:#5a0036;background:rgba(255,255,255,.75);}
    </style>
</head>
<body>
<div class="wrap">
    <h1>Pesanan Saya</h1>

    <div class="card">
        @if(count($keranjang) === 0)
            <div class="empty">Keranjang masih kosong. <a href="{{ route('customer') }}">Kembali pilih menu</a></div>
        @else
            <table>
                <thead>
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th class="right">Qty</th>
                    <th class="right">Subtotal</th>
                    <th class="right">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach($keranjang as $id => $row)
                    <tr>
                        <td>{{ strtolower($row['nama']) }}</td>
                        <td>Rp {{ number_format($row['harga'],0,',','.') }}</td>
                        <td class="right">{{ $row['qty'] }}</td>
                        <td class="right">Rp {{ number_format($row['subtotal'],0,',','.') }}</td>
                        <td class="right">
                            <form method="POST" action="{{ route('pesanan.hapus', $id) }}">
                                @csrf
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="bar">
                <form method="POST" action="{{ route('pesanan.clear') }}">
                    @csrf
                    <button class="btn btn-dark" type="submit">Kosongkan Keranjang</button>
                </form>

                <div class="total">Total: Rp {{ number_format($total,0,',','.') }}</div>

                <div style="display:flex; gap:10px;">
                    <a class="btn btn-dark" href="{{ route('customer') }}">Kembali</a>
                    <a class="btn btn-primary" href="{{ route('checkout.index') }}">Checkout</a>
                </div>
            </div>
        @endif
    </div>
</div>
</body>
</html>