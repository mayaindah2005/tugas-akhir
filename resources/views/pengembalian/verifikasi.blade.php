@extends('layouts.admin')
@section('content')

<style>
.card-box{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 3px 12px rgba(0,0,0,.05);
}

/* TAB */
.tabs{
    display:flex;
    gap:30px;
    margin-bottom:20px;
    font-weight:500;
}
.tab-btn{
    background:none;
    border:none;
    font-size:16px;
    cursor:pointer;
    color:#999;
    padding-bottom:6px;
}
.tab-btn.active{
    color:#4e73df;
    border-bottom:3px solid #4e73df;
    font-weight:600;
}

/* FILTER */
.filter-bar{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}
.search{
    width:300px;
    padding:10px 14px;
    border:1px solid #e5e5e5;
    border-radius:10px;
}
.select{
    padding:10px 14px;
    border:1px solid #e5e5e5;
    border-radius:10px;
}

/* TABLE */
table{width:100%;border-collapse:collapse;}
th{
    text-align:left;
    padding:14px;
    background:#f6f7fb;
    color:#888;
}
td{
    padding:14px;
    border-bottom:1px solid #eee;
}

/* FOTO */
.foto{
    width:55px;
    height:55px;
    border-radius:8px;
    object-fit:cover;
}

/* BUTTON */
.action{display:flex;gap:10px;}
.btn-ok{
    background:#eafaf1;
    color:#1cc88a;
    border:2px solid #1cc88a;
    padding:6px 12px;
    border-radius:8px;
}
.btn-x{
    background:#fdecec;
    color:#e74a3b;
    border:2px solid #e74a3b;
    padding:6px 12px;
    border-radius:8px;
}
.note{
    color:#6f42c1;
    margin-top:15px;
    font-size:14px;
}

/* ================= TAMBAHAN FITUR DETAIL ================= */

.detail-link{
    display:block;
    font-size:12px;
    color:#4e73df;
    margin-top:4px;
    cursor:pointer;
}

/* MODAL */
.modal-bg{
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,.4);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:999;
}
.modal-box{
    background:white;
    width:400px;
    padding:25px;
    border-radius:14px;
}
.modal-title{
    font-weight:600;
    margin-bottom:15px;
}
.detail-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:8px;
}
.modal-actions{
    display:flex;
    gap:10px;
    margin-top:18px;
}
.btn-setuju{
    flex:1;
    background:#1cc88a;
    color:white;
    border:none;
    padding:10px;
    border-radius:8px;
}
.btn-tolak{
    flex:1;
    background:#fdecec;
    color:#e74a3b;
    border:none;
    padding:10px;
    border-radius:8px;
}
</style>

<div class="container-fluid">
<div class="card-box">

<h4 style="margin-bottom:20px">Verifikasi Pengembalian</h4>

<div class="tabs">
    <button class="tab-btn active">Menunggu Verifikasi (3)</button>
</div>

<div class="filter-bar">
    <input type="text" class="search" placeholder="Cari pengembalian...">
    <select class="select">
        <option>Semua Tanggal</option>
    </select>
</div>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Nama Guru</th>
    <th>Alat</th>
    <th>Jumlah</th>
    <th>Tgl Kembali</th>
    <th>Foto Kembali</th>
    <th>Catatan</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<tr>
    <td>1</td>
    <td>Deni Lestari</td>
    <td>Laptop Asus X441</td>
    <td>2 unit</td>
    <td>10 Mei 2025</td>
    <td>
        <img src="https://via.placeholder.com/60" class="foto">
        <span class="detail-link" onclick="openModal()">Lihat Detail</span>
    </td>
    <td>Baik</td>
    <td class="action">
        <button class="btn-ok" onclick="openModal()">✔</button>
        <button class="btn-x">✖</button>
    </td>
</tr>

<tr>
    <td>2</td>
    <td>Rina Wulandari</td>
    <td>Mikroskop Binokuler</td>
    <td>1 unit</td>
    <td>10 Mei 2025</td>
    <td>
        <img src="https://via.placeholder.com/60" class="foto">
        <span class="detail-link" onclick="openModal()">Lihat Detail</span>
    </td>
    <td>Baik</td>
    <td class="action">
        <button class="btn-ok" onclick="openModal()">✔</button>
        <button class="btn-x">✖</button>
    </td>
</tr>

<tr>
    <td>3</td>
    <td>Siti Nurbaliza</td>
    <td>Alat Praktikum Listrik</td>
    <td>1 set</td>
    <td>9 Mei 2025</td>
    <td>
        <img src="https://via.placeholder.com/60" class="foto">
        <span class="detail-link" onclick="openModal()">Lihat Detail</span>
    </td>
    <td>Ada kabel putus</td>
    <td class="action">
        <button class="btn-ok" onclick="openModal()">✔</button>
        <button class="btn-x">✖</button>
    </td>
</tr>
</tbody>
</table>

<div class="note">
Jika disetujui, stok akan otomatis bertambah.
</div>

</div>
</div>

<!-- MODAL DETAIL -->
<div class="modal-bg" id="modalDetail">
    <div class="modal-box">

        <div class="modal-title">Detail Pengembalian</div>

        <div class="detail-row"><span>Nama Guru</span><span>Deni Lestari</span></div>
        <div class="detail-row"><span>NUPTK</span><span>1987654321</span></div>
        <div class="detail-row"><span>No WA</span><span>08123456789</span></div>
        <div class="detail-row"><span>Alat</span><span>Laptop Asus X441</span></div>
        <div class="detail-row"><span>Jumlah</span><span>2 Unit</span></div>
        <div class="detail-row"><span>Tgl Pinjam</span><span>8 Mei 2025</span></div>
        <div class="detail-row"><span>Tgl Kembali</span><span>10 Mei 2025</span></div>
        <div class="detail-row"><span>Keperluan</span><span>Praktikum TK</span></div>

        <div class="modal-actions">
            <button class="btn-tolak" onclick="closeModal()">Tolak</button>
            <button class="btn-setuju" onclick="closeModal()">Setujui</button>
        </div>

    </div>
</div>

<script>
function openModal(){
    document.getElementById('modalDetail').style.display='flex';
}
function closeModal(){
    document.getElementById('modalDetail').style.display='none';
}
</script>

@endsection