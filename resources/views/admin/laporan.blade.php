@extends('layouts.admin')

@section('title','Laporan')
@section('header','Laporan')

@section('content')

<style>
.card-box{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 3px 12px rgba(0,0,0,.05);
}

/* FILTER */
.filter-bar{
    display:flex;
    gap:20px;
    align-items:end;
    margin-bottom:30px;
}
.input-group{
    display:flex;
    flex-direction:column;
    font-size:14px;
}
.input-group input,
.input-group select{
    margin-top:6px;
    padding:10px 14px;
    border:1px solid #e5e5e5;
    border-radius:10px;
    width:200px;
}

.btn-filter{
    background:#6f42c1;
    color:white;
    border:none;
    padding:10px 25px;
    border-radius:10px;
    font-weight:500;
}

/* CARD STAT */
.stats{
    display:flex;
    gap:25px;
}
.stat-card{
    flex:1;
    padding:25px;
    border-radius:16px;
    font-weight:500;
}
.stat-card h2{
    margin-top:10px;
    font-size:32px;
}

/* warna */
.pink{background:#fdecec;color:#e74a3b;}
.green{background:#eafaf1;color:#1cc88a;}
.red{background:#fdecec;color:#e74a3b;}
</style>

<div class="container-fluid">
<div class="card-box">

<h4 style="margin-bottom:25px">Laporan Peminjaman</h4>

<!-- FILTER -->
<div class="filter-bar">

    <div class="input-group">
        Dari Tanggal
        <input type="date" value="2025-04-01">
    </div>

    <div class="input-group">
        Sampai Tanggal
        <input type="date" value="2025-05-10">
    </div>

    <div class="input-group">
        Jenis Laporan
        <select>
            <option>Peminjaman</option>
            <option>Pengembalian</option>
            <option>Kerusakan</option>
        </select>
    </div>

    <button class="btn-filter">Filter</button>

</div>

<!-- STATISTIK -->
<div class="stats">

    <div class="stat-card pink">
        Total Pinjaman
        <h2>45</h2>
    </div>

    <div class="stat-card green">
        Total Pengembalian
        <h2>38</h2>
    </div>

    <div class="stat-card red">
        Alat Rusak
        <h2>7</h2>
    </div>

</div>

</div>
</div>

@endsection