<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>@yield('title')</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins}
body{background:#f5f7fb}

/* ===== SIDEBAR ===== */
.sidebar{
    position:fixed;
    width:250px;
    height:100vh;
    background:linear-gradient(180deg,#0c3c6f,#0d4f8f);
    color:white;
    padding:20px;
}

.brand{
    display:flex;
    gap:10px;
    align-items:center;
    margin-bottom:30px;
}
.brand img{width:45px}
.brand small{opacity:.7}

.menu a{
    display:block;
    padding:14px;
    margin-bottom:8px;
    color:white;
    text-decoration:none;
    border-radius:8px;
}
.menu a.active,
.menu a:hover{background:#1e73e8}

/* tombol logout */
.logout-btn{
    width:100%;
    background:none;
    border:none;
    color:white;
    padding:14px;
    text-align:left;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
}
.logout-btn:hover{background:#1e73e8}

/* ===== HEADER ===== */
header{
    position:fixed;
    left:250px;
    right:0;
    top:0;
    height:70px;
    background:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 30px;
    box-shadow:0 2px 6px rgba(0,0,0,.05);
}

.header-right{
    display:flex;
    align-items:center;
    gap:25px;
}

.notif{
    position:relative;
    font-size:20px;
    cursor:pointer;
}
.badge{
    position:absolute;
    top:-5px;
    right:-8px;
    background:#ff4757;
    color:white;
    font-size:10px;
    padding:2px 6px;
    border-radius:50%;
}

.admin-box{
    display:flex;
    align-items:center;
    gap:10px;
    cursor:pointer;
}
.admin-box img{
    width:35px;
    height:35px;
    border-radius:50%;
}
.admin-text small{
    font-size:12px;
    color:#777;
}

/* ===== MAIN ===== */
main{
    margin-left:250px;
    padding:100px 30px;
}
</style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">

    <div class="brand">
        <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png">
        <div>
            <b>Sistem Peminjaman</b><br>
            <small>Laboratorium Admin</small>
        </div>
    </div>

    <div class="menu">
        <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active':'' }}">
            <i class="fa fa-chart-line"></i> Dashboard
        </a>

        <a href="#"><i class="fa fa-box"></i> Manajemen Alat</a>
        <a href="#"><i class="fa fa-user"></i> Manajemen Guru</a>

        <a href="/admin/approval" class="{{ request()->is('admin/approval') ? 'active':'' }}">
            <i class="fa fa-check-circle"></i> Approval Peminjaman
        </a>

        <!-- ✅ INI YANG DITAMBAHKAN -->
        <a href="/admin/verifikasi-pengembalian"
           class="{{ request()->is('admin/verifikasi-pengembalian') ? 'active':'' }}">
            <i class="fa fa-undo"></i> Verifikasi Pengembalian
        </a>

        <a href="#"><i class="fa fa-file"></i> Laporan</a>

        <!-- LOGOUT -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa fa-sign-out"></i> Logout
            </button>
        </form>

    </div>

</div>

<!-- ===== HEADER ===== -->
<header>

    <h3>@yield('header')</h3>

    <div class="header-right">
        <div class="notif">
            <i class="fa fa-bell"></i>
            <span class="badge">3</span>
        </div>

        <div class="admin-box">
            <img src="https://i.pravatar.cc/40">
            <div class="admin-text">
                <div>Petugas Lab</div>
                <small>Admin</small>
            </div>
            <i class="fa fa-chevron-down"></i>
        </div>
    </div>

</header>

<main>
    @yield('content')
</main>

</body>
</html>