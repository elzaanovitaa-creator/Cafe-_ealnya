<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran</title>
</head>
<body>

<h2>Halaman Pembayaran</h2>

<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>Menu</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Metode</th>
    </tr>

    @foreach ($pesanans as $p)
    <tr>
        <td>{{ $p->menu->nama_menu ?? '-' }}</td>
        <td>{{ $p->qty }}</td>
        <td>Rp {{ number_format($p->total) }}</td>
        <td>{{ $p->metode_pembayaran }}</td>
    </tr>
    @endforeach
</table>

<h3>Total Bayar: Rp {{ number_format($totalBayar) }}</h3>

<form action="{{ route('checkout.proses') }}" method="POST">
    @csrf
    <button type="submit">Bayar Sekarang</button>
</form>

</body>
</html>
