@extends('layouts.admin')
@section('title','Dashboard Admin')
@section('header','Dashboard')

@section('content')

<h2 style="margin-bottom:5px">Selamat datang, Petugas Lab 👋</h2>
<p style="color:#888;margin-bottom:25px">Berikut ringkasan aktivitas sistem hari ini.</p>

<!-- ===== CARD STATS ===== -->
<div class="stats">

    <div class="stat-card blue">
        <div>Total Alat</div>
        <h2>56</h2>
        <small>Semua peralatan</small>
    </div>

    <div class="stat-card orange">
        <div>Pengajuan Pending</div>
        <h2>8</h2>
        <small>Menunggu persetujuan</small>
    </div>

    <div class="stat-card green">
        <div>Pengembalian Pending</div>
        <h2>6</h2>
        <small>Menunggu verifikasi</small>
    </div>

    <div class="stat-card red">
        <div>Alat Rusak</div>
        <h2>5</h2>
        <small>Perlu perhatian</small>
    </div>

    <div class="stat-card purple">
        <div>Total Guru</div>
        <h2>25</h2>
        <small>Terdaftar aktif</small>
    </div>

</div>


<!-- ===== GRID BAWAH ===== -->
<div class="grid-bawah">

    <!-- GRAFIK -->
    <div class="card">
        <h3>Grafik Peminjaman (30 Hari Terakhir)</h3>
        <canvas id="chart"></canvas>
    </div>

    <!-- PENGAJUAN -->
    <div class="card">
        <div class="card-header">
            <h3>Pengajuan Terbaru</h3>
            <a href="#">Lihat semua</a>
        </div>

        <div class="list">
            <div class="item">
                <b>Maya Sari</b>
                <span>Pending</span>
            </div>
            <div class="item">
                <b>Budi Santoso</b>
                <span>Pending</span>
            </div>
            <div class="item">
                <b>Andi Pratama</b>
                <span>Pending</span>
            </div>
        </div>
    </div>

    <!-- PENGEMBALIAN -->
    <div class="card">
        <div class="card-header">
            <h3>Pengembalian Terbaru</h3>
            <a href="#">Lihat semua</a>
        </div>

        <div class="list">
            <div class="item ok">
                <b>Dewi Lestari</b>
                <span>Menunggu Verifikasi</span>
            </div>
            <div class="item ok">
                <b>Rina Wulandari</b>
                <span>Menunggu Verifikasi</span>
            </div>
            <div class="item ok">
                <b>Siti Nurhaliza</b>
                <span>Menunggu Verifikasi</span>
            </div>
        </div>
    </div>

</div>


<!-- ===== STYLE TAMBAHAN ===== -->
<style>
.stats{
 display:grid;
 grid-template-columns:repeat(5,1fr);
 gap:18px;
 margin-bottom:25px;
}

.stat-card{
 background:white;
 padding:20px;
 border-radius:14px;
 box-shadow:0 3px 12px rgba(0,0,0,.07);
}
.stat-card h2{margin:8px 0}
.blue{background:#eef4ff}
.orange{background:#fff3e8}
.green{background:#eaf7f0}
.red{background:#ffecec}
.purple{background:#f3ecff}

.grid-bawah{
 display:grid;
 grid-template-columns:2fr 1fr 1fr;
 gap:20px;
}

.card{
 background:white;
 padding:20px;
 border-radius:14px;
 box-shadow:0 3px 12px rgba(0,0,0,.07);
}

.card-header{
 display:flex;
 justify-content:space-between;
 margin-bottom:15px;
}

.list .item{
 display:flex;
 justify-content:space-between;
 padding:10px 0;
 border-bottom:1px solid #eee;
}

.list span{
 background:#ffe9c7;
 padding:3px 10px;
 border-radius:10px;
 font-size:12px;
}

.item.ok span{background:#e3f2ff;color:#2f73d9}
</style>


<!-- ===== CHART ===== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'),{
 type:'line',
 data:{
  labels:['20 Apr','27 Apr','4 Mei','11 Mei','18 Mei'],
  datasets:[
   {label:'Peminjaman',data:[5,15,30,20,30],borderColor:'#6C5DD3',fill:false},
   {label:'Pengembalian',data:[2,8,12,10,18],borderColor:'#00C897',fill:false}
  ]
 }
});
</script>

@endsection