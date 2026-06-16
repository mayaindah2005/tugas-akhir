<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Guru - Lab Equipment</title>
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
 overflow-y:auto;
}

.brand{margin-bottom:30px}
.brand h2{font-weight:600;}
.brand small{font-weight:400;}

.menu-wrapper{flex:1}

.menu-link{
 text-decoration:none;
 color:inherit;
}

.menu-item{
 padding:14px;
 margin-bottom:5px;
 border-left:4px solid transparent;
 cursor:pointer;
 display:flex;
 gap:10px;
 align-items:center;
 border-radius:6px;
 color:#eaeaea;
 transition:.2s;
}

.menu-item:hover{background:#1e5ecb;}

.menu-item.active{
 background:#2f73d9;
 border-left:4px solid #ffc107;
 color:white;
}

/* PROFILE */
.profile{
 margin-top:auto;
 background:rgba(255,255,255,.15);
 padding:8px;
 border-radius:8px;
 display:flex;
 justify-content:space-between;
 align-items:center;
 cursor:pointer;
 transition:.2s;
 text-decoration:none;
 color:inherit;
}
.profile:hover{background:rgba(255,255,255,.25);}

.avatar{width:26px;height:26px;border-radius:50%}
.profile small{font-size:11px;color:#ddd}

.logout-btn{
 margin-top:10px;
 color:#ffc107;
 text-decoration:none;
 font-weight:500;
 display:flex;
 align-items:center;
 gap:5px;
 padding:10px;
 cursor:pointer;
}

/* ===== MAIN CONTENT ===== */
.main{margin-left:230px;padding:30px;}

.topbar{
 display:flex;
 justify-content:space-between;
 align-items:center;
 margin-bottom:30px;
}
.topbar h2{
 font-size:24px;
 font-weight:600;
 color:#333;
}

/* FORM STYLE */
.card-box{
    background:white;
    padding:30px;
    border-radius:14px;
    box-shadow:0 4px 15px rgba(0,0,0,.04);
    max-width:700px;
}
.form-group{
    margin-bottom:18px;
    display:flex;
    flex-direction:column;
    gap:6px;
}
label{
    font-weight:500;
    color:#555;
    font-size:14px;
}
input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
}
input:focus{
    border-color:#2f73d9;
}
.btn-area{
    display:flex;
    gap:10px;
    margin-top:20px;
}
.btn{
    background:#2f73d9;
    color:white;
    padding:12px 25px;
    border:none;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
    display:inline-block;
    text-decoration:none;
    transition:.2s;
}
.btn:hover{background:#1e5ecb;}

.alert{
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    font-size:14px;
}
.alert-error{background:#f8d7da; color:#721c24; border: 1px solid #f5c6cb;}
.alert-success{background:#d4edda; color:#155724; border: 1px solid #c3e6cb;}

</style>
</head>

<body>

<div class="sidebar">
    <div class="brand">
        <h2>🔬 Lab Equipment<br><small>{{ config('app.name', 'Sistem Peminjaman') }}</small></h2>
    </div>

    <div class="menu-wrapper">
        <a href="{{ route('guru.dashboard') }}" class="menu-link">
            <div class="menu-item">🏠 Dashboard</div>
        </a>
        <a href="{{ route('guru.alat') }}" class="menu-link">
            <div class="menu-item">🧰 Daftar Alat</div>
        </a>
        <a href="{{ route('guru.pinjam') }}" class="menu-link">
            <div class="menu-item">📦 Peminjaman</div>
        </a>
        <a href="{{ route('guru.riwayat') }}" class="menu-link">
            <div class="menu-item">🕘 Riwayat</div>
        </a>
        <a href="{{ route('guru.kembali') }}" class="menu-link">
            <div class="menu-item">↩ Pengembalian</div>
        </a>
    </div>

    <a href="{{ route('guru.profile') }}" class="profile" style="background:rgba(255,255,255,.25); border-left:4px solid #ffc107;">
        <div style="display:flex; gap:8px; align-items:center">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff" class="avatar">
            <div>
                <div>{{ Auth::user()->name }}</div>
                <small>Guru</small>
            </div>
        </div>
        <div>⚙️</div>
    </a>

    <a href="{{ route('logout') }}" class="logout-btn">
        🚪 Logout
    </a>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <h2>Profil Saya</h2>
            <p style="color:#888; font-size:13px; margin-top:4px">Kelola informasi akun Anda di sini.</p>
        </div>
    </div>

    <div class="card-box">
        @if(session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('guru.profile.update') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $guru->name) }}" required>
            </div>

            <div class="form-group">
                <label>Username / NIK *</label>
                <input type="text" name="email" value="{{ old('email', $guru->email) }}" required>
            </div>

            <div class="form-group">
                <label>No WhatsApp (Untuk Notifikasi Fonnte) *</label>
                <input type="text" name="nomor_wa" value="{{ old('nomor_wa', $guru->nomor_wa) }}" required>
                <small style="color:#777; font-size:11px;">Pastikan nomor aktif dan diawali dengan '08...' atau '628...'.</small>
            </div>

            <hr style="margin:20px 0; border:0; border-top:1px solid #eee;">
            
            <h4 style="margin-bottom:15px; color:#333;">Ubah Password</h4>
            <div class="form-group">
                <label>Password Baru (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                <small style="color:#777; font-size:11px;">Minimal 6 karakter jika ingin mengganti password.</small>
            </div>

            <div class="btn-area">
                <button type="submit" class="btn">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
