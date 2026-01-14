<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Metode Pembayaran</title>
  <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
</head>
<body>
  <div class="page-wrap">
    <div class="card">
      <h1 class="title">Pilih Metode Pembayaran</h1>
      <p class="muted">Silakan pilih salah satu metode pembayaran di bawah ini.</p>

      <form method="POST" action="{{ route('checkout.metode.simpan') }}">
        @csrf

        <div class="radio-list">
          <label class="radio-item">
            <input type="radio" name="metode" value="Cash" required>
            <div>
              <b>Cash</b><div class="muted">Bayar langsung di kasir</div>
            </div>
          </label>

          <label class="radio-item">
            <input type="radio" name="metode" value="Transfer Bank" required>
            <div>
              <b>Transfer Bank</b><div class="muted">BCA / BRI / Mandiri</div>
            </div>
          </label>

          <label class="radio-item">
            <input type="radio" name="metode" value="E-Wallet" required>
            <div>
              <b>E-Wallet</b><div class="muted">OVO / DANA / GoPay</div>
            </div>
          </label>
        </div>

        <div class="bar">
          <a class="btn btn-outline" href="{{ route('checkout.index') }}">Kembali</a>
          <button class="btn btn-pink" type="submit">Lanjut</button>
        </div>

      </form>
    </div>
  </div>
</body>
</html>