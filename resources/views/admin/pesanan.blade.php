<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pesanan Saya</title>
  <style>
    body{
      margin:0;
      font-family: Arial, sans-serif;
      min-height:100vh;
      background: linear-gradient(135deg, #f7c7da, #f3d6f0);
      padding:30px 16px;
    }
    .wrap{ max-width:900px; margin:0 auto; }
    .panel{
      background: rgba(255,255,255,.75);
      border:1px solid rgba(255,255,255,.45);
      border-radius:16px;
      padding:16px;
      box-shadow:0 15px 35px rgba(0,0,0,.12);
      backdrop-filter: blur(6px);
    }
    h1{ margin:0 0 12px; color:#a10f62; }
    table{ width:100%; border-collapse: collapse; }
    th, td{ padding:10px; border-bottom:1px solid rgba(0,0,0,.08); text-align:left; }
    .right{ text-align:right; }
    .btn{
      background:#c2187a; color:#fff; border:none; padding:10px 14px;
      border-radius:10px; cursor:pointer; font-weight:800;
    }
    .btn2{
      background:#fff; color:#c2187a; border:1px solid #c2187a; padding:10px 14px;
      border-radius:10px; cursor:pointer; font-weight:800; text-decoration:none;
      display:inline-block;
    }
    .top{ display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; }
    .alert{ margin:12px 0; padding:10px 12px; border-radius:12px; background:rgba(255,255,255,.8); }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="panel">
      <div class="top">
        <h1>Pesanan Saya</h1>
        <div style="display:flex; gap:8px;">
          <a class="btn2" href="{{ route('customer') }}">Kembali ke Menu</a>
          <form method="POST" action="{{ route('pesanan.clear') }}">
            @csrf
            <button class="btn" type="submit">Kosongkan</button>
          </form>
        </div>
      </div>

      @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
      @endif

      @if(empty($keranjang))
        <p>Belum ada pesanan.</p>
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
            @foreach($keranjang as $item)
              <tr>
                <td>{{ $item['nama_menu'] }}</td>
                <td>Rp {{ number_format($item['harga'],0,',','.') }}</td>
                <td class="right">{{ $item['qty'] }}</td>
                <td class="right">Rp {{ number_format($item['qty'] * $item['harga'],0,',','.') }}</td>
                <td class="right">
                  <form method="POST" action="{{ route('pesanan.hapus') }}">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $item['id'] }}">
                    <button class="btn" type="submit">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <div style="margin-top:14px; display:flex; justify-content:flex-end;">
          <div style="min-width:320px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
              <b>Total pcs</b>
              <b>{{ $totalQty }}</b>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:18px;">
              <b>Total Harga</b>
              <b>Rp {{ number_format($totalHarga,0,',','.') }}</b>
            </div>
          </div>
        </div>
      @endif

    </div>
  </div>
</body>
</html>