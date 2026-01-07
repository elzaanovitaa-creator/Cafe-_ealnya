<h2>Pesanan Lunas</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Menu</th>
        <th>Qty</th>
        <th>Total</th>
    </tr>

    @foreach($pesanans as $p)
    <tr>
        <td>{{ $p->nama_menu }}</td>
        <td>{{ $p->qty }}</td>
        <td>Rp {{ number_format($p->total) }}</td>
    </tr>
    @endforeach
</table>
