<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lab Equipment</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Segoe UI}
body{background:#f4f7fb}
.wrapper{display:flex;height:100vh}

/* SIDEBAR */
.sidebar{
 width:260px;
 background:linear-gradient(180deg,#0b3c6f,#0e4f8a);
 color:#fff;
 display:flex;
 flex-direction:column;
 height:100vh;
}
.sidebar-header{
 padding:22px;
 border-bottom:1px solid rgba(255,255,255,.15);
}
.menu-wrapper{flex:1;overflow-y:auto}
.menu{list-style:none;padding:15px 0}

/* MENU LINK (UPDATED) */
.menu a{
 text-decoration:none;
 color:white;
 display:flex;
 align-items:center;
 gap:12px;
 padding:14px 25px;
}
.menu a:hover{background:rgba(255,255,255,.1)}
.active a{background:#1e73e8;margin:0 12px;border-radius:8px}

/* PROFILE */
.profile{
 margin:15px;
 background:rgba(255,255,255,.12);
 padding:8px;
 border-radius:10px;
 display:flex;
 align-items:center;
 gap:10px;
}
.profile img{width:34px;height:34px;border-radius:50%}
.profile small{font-size:12px}

/* LOGOUT */
.logout{padding:18px 22px;border-top:1px solid rgba(255,255,255,.2)}
.logout a{color:white;text-decoration:none}

/* CONTENT */
.content{flex:1;overflow-y:auto;padding:30px}
.topbar{display:flex;justify-content:space-between;margin-bottom:20px}
.search-filter{display:flex;gap:15px;margin-bottom:25px}
input,select{padding:12px;border-radius:10px;border:1px solid #ddd}

/* CARD GRID */
.grid{
 display:grid;
 grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
 gap:20px;
}
.card{
 background:#fff;
 padding:20px;
 border-radius:14px;
 box-shadow:0 3px 12px rgba(0,0,0,.06);
 text-align:center;
}
.card img{height:120px;margin-bottom:10px}
.status{padding:4px 10px;border-radius:6px;font-size:12px}
.tersedia{background:#dff5e7;color:#2ca66f}
.btn-group{display:flex;gap:10px;margin-top:15px}
.btn{flex:1;padding:10px;border:none;border-radius:8px}
.btn-detail{background:#eef2f7}
.btn-pinjam{background:#1e73e8;color:#fff}

/* PAGINATION */
.pagination{
 display:flex;
 justify-content:center;
 gap:10px;
 margin-top:30px;
}
.page{
 padding:8px 14px;
 border-radius:8px;
 background:#e9edf5;
 cursor:pointer;
}
.page.active{background:#1e73e8;color:#fff}

::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-thumb{background:#cfd6e4;border-radius:10px}
</style>
</head>

<body>
<div class="wrapper">

<!-- SIDEBAR -->
<aside class="sidebar">
<div class="sidebar-header">
<h2>🔬 Lab Equipment<br><small>SMPN 1 Contoh</small></h2>
</div>

<div class="menu-wrapper">
<ul class="menu">

<li class="active">
<a href="/dashboard"><span>🏠</span>Dashboard</a>
</li>

<li>
<a href="/alat"><span>🧪</span>Daftar Alat</a>
</li>

<li>
<a href="/peminjaman"><span>📦</span>Peminjaman</a>
</li>

<li>
<a href="/riwayat"><span>🕘</span>Riwayat</a>
</li>

<li>
<a href="/pengembalian"><span>↩</span>Pengembalian</a>
</li>

<li>
<a href="/notifikasi"><span>🔔</span>Notifikasi</a>
</li>

<li>
<a href="/pengaturan"><span>⚙</span>Pengaturan</a>
</li>

</ul>

<div class="profile">
<img src="https://i.pravatar.cc/100">
<div><b>Siti Nurhaliza</b><br><small>Guru</small></div>
</div>

<div class="logout">
<a href="/logout">🚪 Logout</a>
</div>

</div>
</aside>

<!-- CONTENT -->
<main class="content">
<div class="topbar">
<h2>Daftar Alat</h2> 🔔
</div>

<div class="search-filter">
<input type="text" placeholder="Cari alat..." style="width:300px">
<select><option>Semua Kondisi</option></select>
<select><option>Semua Status</option></select>
</div>

<div class="grid" id="cardContainer">
<script>
for(let i=1;i<=12;i++){
document.write(`
<div class="card">
<img src="https://cdn-icons-png.flaticon.com/512/2933/2933245.png">
<h4>Laptop Asus X441</h4>
<p>Stok: ${i} unit</p>
<span class="status tersedia">Tersedia</span>
<div class="btn-group">
<button class="btn btn-detail">Detail</button>
<button class="btn btn-pinjam">Pinjam</button>
</div>
</div>
`);
}
</script>
</div>

<div class="pagination">
<div class="page" id="prevBtn"><</div>
<div class="page active">1</div>
<div class="page">2</div>
<div class="page">3</div>
<div class="page" id="nextBtn">></div>
</div>

</main>
</div>

<script>
const cards=document.querySelectorAll(".card");
const pages=document.querySelectorAll(".page");
const perPage=6;
let currentPage=1;

function showPage(page){
 currentPage=page;
 let start=(page-1)*perPage;
 let end=start+perPage;
 cards.forEach((card,i)=>{
   card.style.display=(i>=start && i<end)?"block":"none";
 });
 pages.forEach(p=>p.classList.remove("active"));
 pages[page].classList.add("active");
}

document.getElementById("nextBtn").onclick=()=>{
 if(currentPage<3) showPage(currentPage+1);
}
document.getElementById("prevBtn").onclick=()=>{
 if(currentPage>1) showPage(currentPage-1);
}

pages.forEach((btn,i)=>{
 if(i!==0 && i!==pages.length-1){
   btn.onclick=()=>showPage(i);
 }
});
showPage(1);
</script>

</body>
</html>