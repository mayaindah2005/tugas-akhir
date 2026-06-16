<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengembalian</title>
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

/* ===== MAIN ===== */
.main{margin-left:230px;padding:30px;}

.topbar{
 display:flex;
 justify-content:space-between;
 align-items:center;
 margin-bottom:20px;
 font-size:22px;
 font-weight:600;
}

.card{
 background:white;
 padding:25px;
 border-radius:14px;
 box-shadow:0 3px 12px rgba(0,0,0,.08);
}

.info-box{
 background:#e3f2fd;
 padding:12px;
 border-radius:8px;
 margin-bottom:20px;
}

.form-grid{
 display:grid;
 grid-template-columns:1fr 1fr;
 gap:20px;
 margin-bottom:20px;
}

select,textarea{
 width:100%;
 padding:12px;
 border:1px solid #ddd;
 border-radius:8px;
 margin-top:6px;
}

textarea{height:120px}

.upload{
 border:2px dashed #cfd8dc;
 padding:20px;
 text-align:center;
 border-radius:10px;
}

video,canvas{
 width:100%;
 border-radius:10px;
 margin-bottom:10px;
 display:none;
}

.capture-btn{
 background:#2f73d9;
 color:white;
 border:none;
 padding:12px 16px;
 border-radius:8px;
 cursor:pointer;
 font-size:15px;
}

.btn{
 background:#2f73d9;
 color:white;
 border:none;
 padding:14px;
 border-radius:8px;
 width:100%;
 font-size:16px;
 cursor:pointer;
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="brand"><h2>🔬 Lab Equipment<br><small>SMPN 1 Contoh</small></h2></div>

    <div class="menu-item">🏠 Dashboard</div>
    <div class="menu-item">🧰 Daftar Alat</div>
    <div class="menu-item">📦 Peminjaman</div>
    <div class="menu-item">🕘 Riwayat</div>
    <div class="menu-item active">↩ Pengembalian</div>

    <div class="divider"></div>

    <div class="menu-item">🔔 Notifikasi</div>
    <div class="menu-item">⚙ Pengaturan</div>

    <div class="profile">
        <div style="display:flex;gap:8px;align-items:center">
            <img src="https://i.pravatar.cc/40" class="avatar">
            <div><div>Siti Nurhaliza</div><small>Guru</small></div>
        </div> ▾
    </div>

    <div class="logout">Logout</div>
</div>

<div class="main">

<div class="topbar">
    <div>Form Pengembalian</div>
    <div>🔔</div>
</div>

<div class="card">
<div class="info-box">Klik tombol → nyalakan kamera → klik lagi untuk ambil foto.</div>

<div class="form-grid">
<div>
<label>Pilih Peminjaman</label>
<select>
<option>-- Pilih Peminjaman --</option>
<option>Laptop Asus X441</option>
</select>

<div style="margin-top:10px">
<b>Laptop Asus X441</b><br>
Tgl Pinjam: 10 Mei 2025<br>
Tgl Kembali: 17 Mei 2025
</div>
</div>

<div class="upload">
<video id="video" autoplay></video>
<canvas id="canvas"></canvas>
<button id="btnCamera" class="capture-btn">📷 Ambil Foto</button>
</div>
</div>

<label>Catatan Kondisi</label>
<textarea placeholder="Tuliskan kondisi alat..."></textarea>
<button class="btn">Kirim Pengembalian</button>

</div>
</div>

<script>
let stream=null;
let started=false;

const video=document.getElementById("video");
const canvas=document.getElementById("canvas");
const btn=document.getElementById("btnCamera");

function getTanggal(){
    const bulan=["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];
    const d=new Date();
    return `${d.getDate()} ${bulan[d.getMonth()]} ${d.getFullYear()} ${d.getHours()}:${d.getMinutes()}`;
}

btn.onclick=async function(){
    if(!started){
        try{
            stream=await navigator.mediaDevices.getUserMedia({video:true});
            video.srcObject=stream;
            video.style.display="block";
            btn.innerText="📸 Ambil Gambar";
            started=true;
        }catch{
            alert("Kamera tidak diizinkan");
        }
        return;
    }

    const ctx=canvas.getContext("2d");
    canvas.width=video.videoWidth;
    canvas.height=video.videoHeight;
    ctx.drawImage(video,0,0);

    const text="Diambil: "+getTanggal();
    ctx.font="20px Poppins";
    ctx.fillStyle="rgba(0,0,0,0.6)";
    ctx.fillRect(0,canvas.height-40,canvas.width,40);
    ctx.fillStyle="#fff";
    ctx.fillText(text,10,canvas.height-12);

    canvas.style.display="block";
    video.style.display="none";

    stream.getTracks().forEach(track=>track.stop());
    btn.innerText="✅ Foto Berhasil";
}
</script>

</body>
</html>