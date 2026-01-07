<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Menu Cafe</title>

    <style>
        :root{
            --pink-1:#ffd6e8;
            --pink-2:#ffb3d9;
            --pink-3:#ff6fb1;
            --pink-4:#b4006a;
            --card:#ffffff;
            --text:#2b2b2b;
        }
        *{box-sizing:border-box}

        body{
            margin:0;
            min-height:100vh;
            font-family: Arial, sans-serif;
            color:var(--text);

            /* Background pink + gambar */
            background-image: url('/storage/menu/login.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* overlay pink */
        .overlay{
            min-height:100vh;
            background: linear-gradient(rgba(255,214,232,.80), rgba(255,214,232,.80));
            padding: 28px 16px;
        }

        .container{
            max-width: 1100px;
            margin: 0 auto;
        }

        .topbar{
            margin-bottom:18px;
        }
        .title{
            margin:0;
            font-size:28px;
            font-weight:800;
            color: var(--pink-4);
        }
        .subtitle{
            margin:6px 0 0;
            font-size:13px;
            opacity:.85;
        }

        .card{
            background: rgba(255,255,255,.93);
            border: 1px solid rgba(0,0,0,.06);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 18px 45px rgba(0,0,0,.18);
            margin-bottom: 18px;
        }

        .card h2{
            margin:0 0 14px;
            font-size:18px;
            color: var(--pink-4);
        }

        /* form */
        .form-grid{
            display:grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .field label{
            display:block;
            font-size:13px;
            margin-bottom:6px;
            color:#444;
        }

        .field input{
            width:100%;
            padding:10px 12px;
            border-radius: 12px;
            border: 1px solid rgba(0,0,0,.14);
            outline:none;
            background:#fff;
        }

        .field input:focus{
            border-color: rgba(255,111,177,.85);
            box-shadow: 0 0 0 4px rgba(255,111,177,.18);
        }

        .actions{
            display:flex;
            gap:10px;
            margin-top: 12px;
        }

        .btn{
            border:none;
            cursor:pointer;
            padding:10px 14px;
            border-radius: 12px;
            font-weight:700;
        }

        .btn-primary{
            background: linear-gradient(135deg, var(--pink-3), var(--pink-4));
            color:#fff;
            box-shadow: 0 12px 25px rgba(180,0,106,.25);
        }

        /* grid menu */
        .menu-grid{
            display:grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 14px;
        }

        .menu-item{
            background: rgba(255,255,255,.95);
            border:1px solid rgba(0,0,0,.06);
            border-radius: 16px;
            overflow:hidden;
            box-shadow: 0 14px 30px rgba(0,0,0,.16);
            display:flex;
            flex-direction:column;
        }

        .menu-item img{
            width:100%;
            height:150px;
            object-fit:cover;
            display:block;
            background: #f3f3f3;
        }

        .menu-body{
            padding:12px 12px 14px;
        }

        .menu-name{
            margin:0 0 6px;
            font-size:16px;
            font-weight:800;
            color:#2a2a2a;
            text-transform: lowercase;
        }

        .menu-meta{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:10px;
            font-size:12px;
            opacity:.85;
            margin-bottom:8px;
        }

        .badge{
            background: rgba(255,111,177,.16);
            border: 1px solid rgba(255,111,177,.35);
            color: var(--pink-4);
            padding:5px 8px;
            border-radius: 999px;
            font-weight:700;
            font-size:12px;
            text-transform: lowercase;
        }

        .price{
            font-weight:900;
            color: var(--pink-4);
            font-size:14px;
        }

        .empty{
            padding:14px;
            background: rgba(255,255,255,.8);
            border: 1px dashed rgba(180,0,106,.35);
            border-radius: 14px;
            color: #5a0036;
        }

        @media (max-width: 800px){
            .form-grid{grid-template-columns:1fr;}
        }
    </style>
</head>

<body>
<div class="overlay">
    <div class="container">

        <div class="topbar">
            <h1 class="title">Admin Menu Cafe</h1>
            <p class="subtitle">Tambah menu & lihat daftar menu</p>
        </div>

        <!-- FORM TAMBAH MENU -->
        <div class="card">
            <h2>Tambah Menu</h2>

            <form method="POST" action="/menu" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">
                    <div class="field">
                        <label>Nama Menu</label>
                        <input type="text" name="nama_menu" placeholder="Contoh: caramel macchiato" required>
                    </div>

                    <div class="field">
                        <label>Kategori</label>
                        <input type="text" name="kategori" placeholder="minuman / makanan / dessert" required>
                    </div>

                    <div class="field">
                        <label>Harga</label>
                        <input type="number" name="harga" placeholder="Contoh: 25000" required>
                    </div>

                    <div class="field">
                        <label>Stok</label>
                        <input type="number" name="stok" placeholder="Contoh: 10" required>
                    </div>

                    <div class="field" style="grid-column: 1 / -1;">
                        <label>Gambar</label>
                        <input type="file" name="gambar">
                    </div>
                </div>

                <div class="actions">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>
            </form>
        </div>

       
    </div>
</div>
</body>
</html>