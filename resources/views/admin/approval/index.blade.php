@extends('layouts.admin')
@section('title','Approval')
@section('header','')

@section('content')

<style>
.wrapper{
    background:#fff;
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
    color:#6f42c1;
    border-bottom:3px solid #6f42c1;
    font-weight:600;
}

/* FILTER */
.filter-bar{
    display:flex;
    gap:15px;
    margin-bottom:15px;
}
.filter-bar select,
.filter-bar input{
    padding:10px 14px;
    border:1px solid #e5e5e5;
    border-radius:10px;
    outline:none;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}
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

/* BUTTON */
.action{
    display:flex;
    gap:8px;
}
.btn-ok{
    background:#eafaf1;
    color:#1cc88a;
    border:none;
    padding:6px 10px;
    border-radius:8px;
}
.btn-x{
    background:#fdecec;
    color:#e74a3b;
    border:none;
    padding:6px 10px;
    border-radius:8px;
}
</style>
<style>
    /* ===== MODAL DETAIL ===== */
.modal-bg{
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,.35);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:999;
}

.modal-box{
    width:420px;
    background:#fff;
    border-radius:14px;
    padding:25px 30px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
    animation:pop .2s ease;
}

@keyframes pop{
    from{transform:scale(.9);opacity:0}
    to{transform:scale(1);opacity:1}
}

.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.modal-header h3{font-size:18px}
.close{
    cursor:pointer;
    font-size:18px;
    color:#999;
}

.detail-grid{
    display:grid;
    grid-template-columns:140px 1fr;
    row-gap:10px;
    font-size:14px;
}
.detail-grid span:first-child{
    color:#888;
}

.modal-footer{
    margin-top:25px;
    display:flex;
    justify-content:space-between;
}

.btn-tolak{
    background:#e74a3b;
    color:white;
    border:none;
    padding:10px 28px;
    border-radius:8px;
    font-weight:600;
}

.btn-setujui{
    background:#1cc88a;
    color:white;
    border:none;
    padding:10px 28px;
    border-radius:8px;
    font-weight:600;
}

/* ================= TAB HISTORY ================= */
#historyTab{display:none;margin-top:25px}

/* filter riwayat */
.history-filter{
    display:flex;
    gap:15px;
    margin-bottom:20px;
    align-items:end;
}
.history-filter input{
    padding:10px 14px;
    border:1px solid #e5e5e5;
    border-radius:10px;
}

/* tombol detail */
.btn-detail{
    background:#4e73df;
    color:white;
    border:none;
    padding:6px 14px;
    border-radius:8px;
    cursor:pointer;
}

/* STATUS */
.status-ok{color:#1cc88a;font-weight:600}
.status-no{color:#e74a3b;font-weight:600}

/* MODAL */
.modal-bg{
    display:none;
    position:fixed;
    top:0;left:0;right:0;bottom:0;
    background:rgba(0,0,0,.4);
    justify-content:center;
    align-items:center;
    z-index:999;
}
.modal-box{
    background:white;
    width:420px;
    border-radius:16px;
    padding:25px;
    position:relative;
}
.modal-close{
    position:absolute;
    right:15px;
    top:10px;
    cursor:pointer;
}
.modal-btns{
    display:flex;
    gap:10px;
    margin-top:20px;
}
.modal-btns button{
    flex:1;
    border:none;
    padding:10px;
    border-radius:10px;
    color:white;
}
.btn-tolak{background:#e74a3b}
.btn-setuju{background:#1cc88a}

</style>

<div class="wrapper">

    <h2 style="margin-bottom:20px">Approval Peminjaman</h2>

    <!-- TAB -->
   <div class="tabs">
    <button class="tab-btn active" onclick="openTab('pending')">
        Menunggu Persetujuan (3)
    </button>

    <button class="tab-btn" onclick="openTab('history')">
        Riwayat Persetujuan
    </button>
</div>

    <!-- FILTER -->
    <div class="filter-bar">
        <select>
            <option>Semua Tanggal</option>
        </select>
        <input type="text" placeholder="Cari pengajuan...">
    </div>
<div id="pendingTab">
    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Keperluan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Maya Sari</td>
                <td>Laptop Asus X441</td>
                <td>2 unit</td>
                <td>10 Mei 2025</td>
                <td>12 Mei 2025</td>
                <td>Praktikum TIK</td>
                <td class="action">
                    <button class="btn-ok">✔</button>
                    <button class="btn-x">✖</button>
                </td>
            </tr>

            <tr>
                <td>2</td>
                <td>Budi Santoso</td>
                <td>Proyektor Epson EB-X05</td>
                <td>1 unit</td>
                <td>10 Mei 2025</td>
                <td>11 Mei 2025</td>
                <td>Presentasi</td>
                <td class="action">
                    <button class="btn-ok">✔</button>
                    <button class="btn-x">✖</button>
                </td>
            </tr>

            <tr>
                <td>3</td>
                <td>Andi Pratama</td>
                <td>Kamera Canon EOS 1000D</td>
                <td>1 unit</td>
                <td>11 Mei 2025</td>
                <td>13 Mei 2025</td>
                <td>Dokumentasi</td>
                <td class="action">
                    <button class="btn-ok">✔</button>
                    <button class="btn-x">✖</button>
                </td>
            </tr>
        </tbody>

    </table>
    <!-- ================= RIWAYAT PERSETUJUAN ================= -->
<div id="historyTab">

    <h2 style="margin:30px 0 10px">Riwayat Pengajuan</h2>

    <div class="history-filter">
        <div>
            <label>Dari Tanggal</label><br>
            <input type="date">
        </div>

        <div>
            <label>Sampai Tanggal</label><br>
            <input type="date">
        </div>

        <div>
            <label>Cari Pengajuan</label><br>
            <input type="text" placeholder="Nama guru / alat...">
        </div>

        <button class="btn-detail">Filter</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Detail</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Laptop Asus X441</td>
                <td>2 Unit</td>
                <td>10 Mei 2025</td>
                <td>12 Mei 2025</td>
                <td class="status-ok">Disetujui</td>
                <td><button onclick="openModal()" class="btn-detail">Detail</button></td>
            </tr>

            <tr>
                <td>Proyektor Epson</td>
                <td>1 Unit</td>
                <td>10 Mei 2025</td>
                <td>11 Mei 2025</td>
                <td class="status-no">Ditolak</td>
                <td><button onclick="openModal()" class="btn-detail">Detail</button></td>
            </tr>
        </tbody>
    </table>

</div>
</div>
<!-- ================= MODAL DETAIL ================= -->
<div class="modal-bg" id="modalDetail">
    <div class="modal-box">
        <span class="modal-close" onclick="closeModal()">✖</span>
        <h3>Detail Pengajuan</h3>

        <table style="margin-top:15px">
            <tr><td>Nama Guru</td><td>: Maya Sari</td></tr>
            <tr><td>NIP/NUPTK</td><td>: 198909102000002001</td></tr>
            <tr><td>No Whatsapp</td><td>: 081234567890</td></tr>
            <tr><td>Alat</td><td>: Laptop Asus X441</td></tr>
            <tr><td>Jumlah</td><td>: 2 unit</td></tr>
            <tr><td>Tanggal Pinjam</td><td>: 10 Mei 2025</td></tr>
            <tr><td>Tanggal Kembali</td><td>: 12 Mei 2025</td></tr>
            <tr><td>Keperluan</td><td>: Praktikum TIK kelas 9</td></tr>
        </table>
</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Keperluan</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Maya Sari</td>
                <td>Laptop Asus X441</td>
                <td>2 unit</td>
                <td>10 Mei 2025</td>
                <td>12 Mei 2025</td>
                <td>Praktikum TIK</td>
                <td style="color:#1cc88a;font-weight:600">Disetujui</td>
            </tr>
        </tbody>
    </table>

</div>
        <div class="modal-btns">
            <button class="btn-tolak">Tolak</button>
            <button class="btn-setuju">Setujui</button>
        </div>
    </div>
</div>
<script>
function openTab(tab){
    document.getElementById('pendingTab').style.display = 'none';
    document.getElementById('historyTab').style.display = 'none';

    document.querySelectorAll('.tab-btn').forEach(btn=>btn.classList.remove('active'));

    if(tab=='pending'){
        document.getElementById('pendingTab').style.display='block';
        document.querySelectorAll('.tab-btn')[0].classList.add('active');
    }else{
        document.getElementById('historyTab').style.display='block';
        document.querySelectorAll('.tab-btn')[1].classList.add('active');
    }
}
</script>
@endsection