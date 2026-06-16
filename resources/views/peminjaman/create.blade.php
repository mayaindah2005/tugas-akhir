<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Peminjaman</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins}
body{background:#f5f7fb}

/* ===== SIDEBAR ===== */
.sidebar{
 position:fixed;
 width:230px;
 height:100vh;
 background:linear-gradient(180deg,#123a6b,#184a80);
 color:white;
 padding:20px;
 display:flex;
 flex-direction:column;

 /* 🔥 TAMBAHAN BIAR SCROLL */
 overflow-y:auto;
 overflow-x:hidden;
 scrollbar-width:thin;
}

/* SCROLLBAR CUSTOM */
.sidebar::-webkit-scrollbar{width:6px;}
.sidebar::-webkit-scrollbar-thumb{
 background:rgba(255,255,255,.3);
 border-radius:10px;
}
.sidebar::-webkit-scrollbar-track{background:transparent;}

.brand{margin-bottom:30px;}
.brand h2{font-weight:600;}
.brand small{font-weight:400;}

/* MENU */
.menu-wrapper{flex:1}

.menu-item{
 padding:14px;
 margin-bottom:5px;
 border-left:4px solid transparent;
 cursor:pointer;
 display:flex;
 align-items:center;
 gap:10px;
 border-radius:6px;
 transition:.2s;
 color:#eaeaea;
}

.menu-item:hover{background:#1e5ecb;}

.menu-item.active{
 background:#2f73d9;
 border-left:4px solid #ffc107;
 color:white;
}

.divider{
 height:1px;
 background:rgba(255,255,255,.2);
 margin:15px 0;
}

/* PROFILE */
.profile{
 margin-top:auto;
 background:rgba(255,255,255,.15);
 padding:8px;
 border-radius:8px;
 display:flex;
 align-items:center;
 justify-content:space-between;
}

.profile-left{display:flex;align-items:center;gap:8px}
.avatar{width:28px;height:28px;border-radius:50%}
.profile small{font-size:11px;color:#ddd}

/* LOGOUT */
.logout{margin-top:10px;color:#fff;cursor:pointer;}

/* ===== CONTENT ===== */
.content{margin-left:230px;padding:30px}
.header{display:flex;justify-content:space-between;margin-bottom:20px}

.card{
 background:white;
 padding:25px;
 border-radius:14px;
 box-shadow:0 3px 12px rgba(0,0,0,.07);
 margin-bottom:20px;
}

.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px}

input,select,textarea{
 width:100%;
 padding:12px;
 border-radius:10px;
 border:1px solid #ddd;
 margin-top:8px;
}

textarea{height:90px}

table{width:100%;border-collapse:collapse;margin-top:10px}
th,td{padding:14px;border-bottom:1px solid #eee;text-align:left}

.actions{display:flex;justify-content:flex-end;gap:15px;margin-top:20px}

.btn{padding:12px 20px;border:none;border-radius:10px;cursor:pointer}
.btn-reset{background:#eef2f7}
.btn-submit{background:#2f73d9;color:white}
</style>
</head>

<body>

<div class="sidebar">
    <div class="brand">
        <h2>🔬 Lab Equipment<br><small>SMPN 1 Contoh</small></h2>
    </div>

    <div class="menu-wrapper">
        <div class="menu-item">🏠 Dashboard</div>
        <div class="menu-item">🧰 Daftar Alat</div>
        <div class="menu-item active">📦 Peminjaman</div>
        <div class="menu-item">🕘 Riwayat</div>
        <div class="menu-item">↩ Pengembalian</div>

        <div class="divider"></div>

        <div class="menu-item">🔔 Notifikasi</div>
        <div class="menu-item">⚙ Pengaturan</div>
    </div>

    <div class="profile">
        <div class="profile-left">
            <img src="https://i.pravatar.cc/40" class="avatar">
            <div>
                <div>Annisa</div>
                <small>Guru</small>
            </div>
        </div>
        <div>▾</div>
    </div>

    <div class="logout">Logout</div>
</div>

<div class="content">
<div class="header">
    <h2>Form Peminjaman</h2>
    🔔
</div>

<form method="POST" action="{{ route('peminjaman.store') }}">
@csrf

<div class="card">
    <div class="grid-2">
        <div>
            <label>Pilih Alat</label>
            <select name="alat_id">
                <option>Pilih alat...</option>
                <option>Laptop Asus X441</option>
                <option>Proyektor Epson</option>
            </select>
        </div>

        <div>
            <label>Jumlah</label>
            <input type="number" name="jumlah">
        </div>

        <div>
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam">
        </div>

        <div>
            <label>Rencana Tanggal Kembali</label>
            <input type="date" name="tgl_kembali">
        </div>
    </div>

    <div style="margin-top:20px">
        <label>Keperluan</label>
        <textarea name="keperluan"></textarea>
    </div>
</div>

<div class="card">
    <h3>Daftar Alat yang Dipilih</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Laptop Asus X441</td>
                <td>2 unit</td>
                <td>10 Mei 2025</td>
                <td>17 Mei 2025</td>
                <td>🗑</td>
            </tr>
        </tbody>
    </table>

    <div class="actions">
        <button type="reset" class="btn btn-reset">Bersihkan</button>
        <button type="submit" class="btn btn-submit">Ajukan Peminjaman</button>
    </div>
</div>

</form>
</div>
</body>
</html>