@php
    use Illuminate\Support\Str;

    $menus = collect($menus ?? []);

    // ✅ Closure (bukan function) biar gak error redeclare
    $findMenuImage = function($nama) {
        $nama = trim($nama);

        $candidates = [
            $nama . '.jpg',
            $nama . '.jpeg',
            $nama . '.png',
            Str::slug($nama, ' ') . '.jpg',
            Str::slug($nama, ' ') . '.jpeg',
            Str::slug($nama, ' ') . '.png',
        ];

        foreach ($candidates as $file) {
            $path = public_path('storage/menu/' . $file);
            if (file_exists($path)) {
                // biar space aman jadi %20
                $safe = str_replace(' ', '%20', $file);
                return asset('storage/menu/' . $safe);
            }
        }

        $fallbackJpg = public_path('storage/menu/default.jpg');
        $fallbackPng = public_path('storage/menu/default.png');

        if (file_exists($fallbackJpg)) return asset('storage/menu/default.jpg');
        if (file_exists($fallbackPng)) return asset('storage/menu/default.png');

        return '';
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Cafe Ealnya - Customer</title>

    <style>
        :root{
            --pink-1:#ffd6e8;
            --pink-3:#ff6fb1;
            --pink-4:#b4006a;
            --text:#2b2b2b;
        }
        *{box-sizing:border-box}
        body{
            margin:0;
            min-height:100vh;
            font-family: Arial, sans-serif;
            color:var(--text);
            background-image: url('/storage/menu/login.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .overlay{
            min-height:100vh;
            background: linear-gradient(rgba(255,214,232,.84), rgba(255,214,232,.84));
            padding: 26px 16px;
        }
        .container{max-width:1100px;margin:0 auto;}
        .header{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;margin-bottom:14px;}
        h1{margin:0;font-size:28px;font-weight:900;color:var(--pink-4);}
        .subtitle{margin:6px 0 0;font-size:13px;opacity:.85;}

        .btn{
            border:none;cursor:pointer;padding:10px 14px;border-radius:12px;font-weight:900;
            text-decoration:none;display:inline-block;
        }
        .btn-primary{
            background: linear-gradient(135deg, var(--pink-3), var(--pink-4));
            color:#fff;box-shadow:0 12px 25px rgba(180,0,106,.25);
        }

        .card{
            background: rgba(255,255,255,.93);
            border:1px solid rgba(0,0,0,.06);
            border-radius:16px;
            padding:16px;
            box-shadow:0 18px 45px rgba(0,0,0,.18);
        }
        .card h2{margin:0 0 12px;font-size:18px;color:var(--pink-4);}

        .grid{
            display:grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap:14px;
        }
        .item{
            background: rgba(255,255,255,.97);
            border:1px solid rgba(0,0,0,.06);
            border-radius:16px;overflow:hidden;
            box-shadow:0 14px 30px rgba(0,0,0,.16);
            display:flex;flex-direction:column;min-height:320px;
        }
        .item img{width:100%;height:150px;object-fit:cover;display:block;background:#f3f3f3;}
        .body{padding:12px 12px 14px;display:flex;flex-direction:column;gap:8px;flex:1;}
        .name{margin:0;font-size:16px;font-weight:900;text-transform:lowercase;}
        .meta{display:flex;justify-content:space-between;align-items:center;gap:10px;font-size:12px;opacity:.85;}
        .badge{
            background: rgba(255,111,177,.16);
            border:1px solid rgba(255,111,177,.35);
            color:var(--pink-4);padding:5px 8px;border-radius:999px;
            font-weight:900;font-size:12px;text-transform:lowercase;
        }
        .price{font-weight:900;color:var(--pink-4);font-size:14px;}
        .bottom{margin-top:auto;display:flex;justify-content:space-between;align-items:center;gap:10px;}
        .qty{width:56px;padding:8px;border-radius:10px;border:1px solid rgba(0,0,0,.15);outline:none;}
        .btn-small{padding:9px 12px;border-radius:10px;font-weight:900;font-size:13px;white-space:nowrap;}
        .empty{padding:14px;background:rgba(255,255,255,.8);border:1px dashed rgba(180,0,106,.35);border-radius:14px;color:#5a0036;}
        .flash{margin-bottom:12px;padding:10px 12px;border-radius:12px;background:rgba(255,255,255,.85);border:1px solid rgba(0,0,0,.08);}
    </style>
</head>

<body>
<div class="overlay">
    <div class="container">

        <div class="header">
            <div>
                <h1>Cafe Ealnya</h1>
                <p class="subtitle">Daftar menu customer </p>
            </div>
            <a class="btn btn-primary" href="{{ route('pesanan.index') }}">Lihat Pesanan</a>
        </div>

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        <div class="card">
            <h2>Daftar Menu</h2>

            @if($menus->count() === 0)
                <div class="empty">Belum ada menu.</div>
            @else
                <div class="grid">
                    @foreach($menus as $m)
                        @php
                            $nama = trim($m->nama_menu ?? $m->nama ?? '');
                            $kategori = strtolower(trim($m->kategori ?? 'kategori'));
                            $stok = $m->stok ?? '-';
                            $harga = (int) ($m->harga ?? 0);
                            $img = $findMenuImage($nama);
                        @endphp

                        <div class="item">
                            <img src="{{ $img }}" alt="menu">

                            <div class="body">
                                <p class="name">{{ strtolower($nama) }}</p>

                                <div class="meta">
                                    <span class="badge">{{ $kategori }}</span>
                                    <span>Stok: {{ $stok }}</span>
                                </div>

                                <div class="price">
                                    Rp {{ number_format($harga, 0, ',', '.') }}
                                </div>

                                <form class="bottom" method="POST" action="{{ route('pesanan.tambah', $m->id) }}">
                                    @csrf
                                    <input class="qty" type="number" name="qty" value="1" min="1">
                                    <button class="btn btn-primary btn-small" type="submit">Tambah Pesanan</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</div>
</body>
</html>