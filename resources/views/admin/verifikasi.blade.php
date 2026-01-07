<h2>Verifikasi Pembayaran</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Menu</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>

    @foreach($pesanans as $p)
    <tr>
        <td>{{ $p->nama_menu }}</td>
        <td>{{ $p->qty }}</td>
        <td>Rp {{ number_format($p->total) }}</td>
        <td>
            <form method="POST" action="/admin/verifikasi/{{ $p->id }}">
                @csrf
                <button type="submit">Verifikasi</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
