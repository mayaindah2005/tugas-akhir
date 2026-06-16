<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Peminjaman</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins}
body{background:#f5f7fb}

/* ===== SIDEBAR (SUDAH DISAMAKAN) ===== */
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

/* HOVER */
.menu-item:hover{
 background:#1e5ecb;
}

/* ACTIVE */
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
 justify-content:space-between;
 align-items:center;
}

.avatar{width:26px;height:26px;border-radius:50%}
.profile small{font-size:11px;color:#ddd}

.logout{margin-top:10px}

/* ===== CONTENT ===== */
.content{
 margin-left:230px;
 padding:90px 30px 30px;
}

.header{
 display:flex;
 justify-content:space-between;
 margin-bottom:20px;
 font-weight:600;
 font-size:20px;
}

.card{
 background:white;
 padding:25px;
 border-radius:14px;
 box-shadow:0 3px 12px rgba(0,0,0,.08);
}

/* TABLE */
table{
 width:100%;
 border-collapse:collapse;
 margin-top:20px;
}
th,td{
 padding:14px;
 border-bottom:1px solid #eee;
 text-align:left;
}

/* STATUS BADGE */
.badge{
 padding:6px 12px;
 border-radius:20px;
 font-size:12px;
 font-weight:600;
}
.approved{background:#d4edda;color:#1e7e34}
.pending{background:#fff3cd;color:#ff9800}
.done{background:#e0f2f1;color:#00897b}
.rejected{background:#fdecea;color:#e53935}

/* PAGINATION */
.pagination{
 display:flex;
 justify-content:center;
 gap:8px;
 margin-top:25px;
}
.page{
 width:34px;height:34px;
 border-radius:6px;
 display:flex;
 align-items:center;
 justify-content:center;
 background:#eef2f7;
 cursor:pointer;
}
.page.active{background:#2f73d9;color:white}

.filter{
 padding:10px;
 border-radius:8px;
 border:1px solid #ddd;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">
        <h2>🔬 Lab Equipment<br><small>SMPN 1 Contoh</small></h2>
    </div>

    <div class="menu-item">🏠 Dashboard</div>
    <div class="menu-item">🧰 Daftar Alat</div>
    <div class="menu-item">📦 Peminjaman</div>
    <div class="menu-item active">🕘 Riwayat</div>
    <div class="menu-item">↩ Pengembalian</div>

    <div class="divider"></div>

    <div class="menu-item">🔔 Notifikasi</div>
    <div class="menu-item">⚙ Pengaturan</div>

    <div class="profile">
        <div style="display:flex;gap:8px;align-items:center">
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

<div class="header">
    <h2>Riwayat Peminjaman</h2>
    🔔
</div>

<div class="card">

<select class="filter">
    <option>Semua Status</option>
    <option>Disetujui</option>
    <option>Menunggu</option>
    <option>Selesai</option>
    <option>Ditolak</option>
</select>

<table>
<thead>
<tr>
<th>No</th>
<th>Tanggal Pengajuan</th>
<th>Alat</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<tr>
<td>1</td><td>10 Mei 2025</td><td>Laptop Asus X441</td><td>10 Mei 2025</td><td>17 Mei 2025</td>
<td><span class="badge approved">Disetujui</span></td><td><a href="#">Detail</a></td>
</tr>

<tr>
<td>2</td><td>9 Mei 2025</td><td>Proyektor Epson EB-X05</td><td>10 Mei 2025</td><td>17 Mei 2025</td>
<td><span class="badge pending">Menunggu</span></td><td><a href="#">Detail</a></td>
</tr>

<tr>
<td>3</td><td>5 Mei 2025</td><td>Kamera Canon EOS 1200D</td><td>5 Mei 2025</td><td>12 Mei 2025</td>
<td><span class="badge approved">Disetujui</span></td><td><a href="#">Detail</a></td>
</tr>

<tr>
<td>4</td><td>2 Mei 2025</td><td>Alat Praktikum Listrik</td><td>2 Mei 2025</td><td>5 Mei 2025</td>
<td><span class="badge done">Selesai</span></td><td><a href="#">Detail</a></td>
</tr>

<tr>
<td>5</td><td>20 Apr 2025</td><td>Mikroskop Binokuler</td><td>20 Apr 2025</td><td>23 Apr 2025</td>
<td><span class="badge rejected">Ditolak</span></td><td><a href="#">Detail</a></td>
</tr>
</tbody>
</table>

<div class="pagination">
<div class="page">‹</div>
<div class="page active">1</div>
<div class="page">2</div>
<div class="page">3</div>
<div class="page">›</div>
</div>

</div>
</div>

<script>
const rowsPerPage = 3;
const rows = document.querySelectorAll("tbody tr");
const pages = document.querySelectorAll(".page");

let currentPage = 1;
const totalPages = Math.ceil(rows.length / rowsPerPage);

function showPage(page){
    currentPage = page;

    rows.forEach(r => r.style.display = "none");

    const start = (page-1) * rowsPerPage;
    const end = start + rowsPerPage;

    for(let i=start;i<end;i++){
        if(rows[i]) rows[i].style.display = "table-row";
    }

    pages.forEach(p=>p.classList.remove("active"));
    pages[page].classList.add("active");
}

pages.forEach((btn,index)=>{
    if(index!==0 && index!==pages.length-1){
        btn.onclick = ()=>showPage(index);
    }
});

pages[0].onclick = ()=>{
    if(currentPage>1) showPage(currentPage-1);
}

pages[pages.length-1].onclick = ()=>{
    if(currentPage<totalPages) showPage(currentPage+1);
}

showPage(1);
</script>

</body>
</html>