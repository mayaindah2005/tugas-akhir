<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Notifikasi</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins}
body{background:#eef1f5}

/* SIDEBAR */
.sidebar{
    position:fixed;
    width:230px;
    height:100vh;
    background:linear-gradient(180deg,#0c3c6f,#0d4f8f);
    color:white;
    padding:20px;
    display:flex;
    flex-direction:column;
    overflow-y:auto;
}
.brand{margin-bottom:30px}
.menu-wrapper{flex:1}

.menu-item{
    padding:14px;
    margin-bottom:6px;
    border-left:4px solid transparent;
    cursor:pointer;
    display:flex;
    gap:10px;
    align-items:center;
    border-radius:8px;
}
.menu-item:hover,.menu-item.active{
    background:#1e73e8;
    border-left:4px solid #ffc107;
}
.divider{
    height:1px;
    background:rgba(255,255,255,.3);
    margin:15px 0;
}

/* PROFILE */
.profile{
    margin-top:auto;
    background:rgba(255,255,255,.15);
    padding:10px;
    border-radius:10px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.profile-left{display:flex;gap:8px;align-items:center}
.avatar{width:30px;height:30px;border-radius:50%}
.logout{margin-top:10px}

/* CONTENT */
.content{margin-left:230px;padding:30px}

.card{
    background:#fff;
    border-radius:18px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.bell{position:relative}
.badge{
    position:absolute;
    top:-6px;
    right:-6px;
    background:red;
    color:white;
    font-size:10px;
    padding:2px 6px;
    border-radius:50%;
}

/* LIST */
.notif-wrapper{
    background:#f7f9fc;
    padding:15px;
    border-radius:15px;
}

.notif{
    display:flex;
    gap:15px;
    padding:15px;
    border-radius:12px;
    background:white;
    margin-bottom:12px;
    align-items:flex-start;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
}

.icon{
    width:45px;
    height:45px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
}

.success{background:#e6f4ea;color:#2e7d32}
.warning{background:#fff3cd;color:#f57c00}
.info{background:#e3f2fd;color:#1976d2}
.danger{background:#fdecea;color:#d32f2f}

.text small{
    display:block;
    margin-top:5px;
    color:#888;
    font-size:12px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">
        <h2>🔬 Lab Equipment<br><small>SMPN 1 Contoh</small></h2>
    </div>

    <div class="menu-wrapper">
        <div class="menu-item">🏠 Dashboard</div>
        <div class="menu-item">🧰 Daftar Alat</div>
        <div class="menu-item">📦 Peminjaman</div>
        <div class="menu-item">🕘 Riwayat</div>
        <div class="menu-item">↩ Pengembalian</div>

        <div class="divider"></div>

        <div class="menu-item active">🔔 Notifikasi</div>
        <div class="menu-item">⚙ Pengaturan</div>
    </div>

    <div class="profile">
        <div class="profile-left">
            <img src="https://i.pravatar.cc/40" class="avatar">
            <div>
                <div>Siti Nurhaliza</div>
                <small>Guru</small>
            </div>
        </div>
        ▾
    </div>

    <div class="logout">Logout</div>
</div>

<!-- CONTENT -->
<div class="content">
<div class="card">

<div class="header">
    <h3>Notifikasi</h3>
    <div class="bell">
        🔔
        <div class="badge">{{ count($notifikasi) }}</div>
    </div>
</div>

<div class="notif-wrapper">

@foreach($notifikasi as $n)
<div class="notif">
    <div class="icon {{ $n['tipe'] }}">
        @if($n['tipe']=='success') ✔
        @elseif($n['tipe']=='warning') ⚠
        @elseif($n['tipe']=='info') 🔔
        @else ✖
        @endif
    </div>

    <div class="text">
        {{ $n['judul'] }}
        <small>{{ $n['tanggal'] }}</small>
    </div>
</div>
@endforeach

</div>

</div>
</div>

</body>
</html>