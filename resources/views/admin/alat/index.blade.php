@extends('layouts.admin') {{-- layout sidebar yg tadi kita buat --}}

@section('title','Manajemen Alat')
@section('header','Manajemen Alat')

@section('content')

<style>
.card-box{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
}

/* tombol tambah */
.btn-primary{
    background:#4e73df;
    color:white;
    padding:10px 18px;
    border:none;
    border-radius:8px;
    font-weight:500;
}

/* search & filter */
.top-tools{
    display:flex;
    gap:15px;
    margin:20px 0;
}
.top-tools input,.top-tools select{
    padding:10px 15px;
    border:1px solid #e0e0e0;
    border-radius:8px;
    width:250px;
}

/* table */
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:14px;
    border-bottom:1px solid #eee;
    text-align:left;
}
th{color:#888;font-weight:500}

.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:500;
}
.good{background:#e8f7ee;color:#1cc88a}
.bad{background:#fdeaea;color:#e74a3b}
.ready{background:#e8f7ee;color:#1cc88a}
.notready{background:#fdeaea;color:#e74a3b}

.action i{
    padding:8px;
    border-radius:6px;
    margin-right:5px;
    cursor:pointer;
}
.edit{background:#eaf1ff;color:#4e73df}
.delete{background:#fdeaea;color:#e74a3b}

/* pagination */
.pagination{
    text-align:center;
    margin-top:20px;
}
.pagination span{
    padding:8px 14px;
    margin:3px;
    border-radius:6px;
    background:#eee;
}
.pagination .active{
    background:#4e73df;
    color:white;
}
</style>

<div class="card-box">

    <!-- tombol tambah -->
    <div style="display:flex;justify-content:space-between;align-items:center">
        <h3></h3>
       <a href="/admin/alat/create" class="btn-primary">+ Tambah Alat</a>
    </div>

    <!-- search -->
    <div class="top-tools">
        <input type="text" placeholder="Cari nama alat, kode, atau kategori...">
        <select>
            <option>Semua Kategori</option>
        </select>
        <select>
            <option>Semua Kondisi</option>
        </select>
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Alat</th>
                <th>Kode</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kondisi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td><img src="https://cdn-icons-png.flaticon.com/512/2920/2920222.png" width="45"></td>
                <td>Laptop Asus X441</td>
                <td>LAB-001</td>
                <td>Elektronik</td>
                <td>6 unit</td>
                <td><span class="status good">Baik</span></td>
                <td><span class="status ready">Tersedia</span></td>
                <td class="action">
                    <i class="fa fa-pen edit"></i>
                    <i class="fa fa-trash delete"></i>
                </td>
            </tr>

            <tr>
                <td>2</td>
                <td><img src="https://cdn-icons-png.flaticon.com/512/3659/3659899.png" width="45"></td>
                <td>Proyektor Epson EB-X05</td>
                <td>LAB-002</td>
                <td>Elektronik</td>
                <td>2 unit</td>
                <td><span class="status good">Baik</span></td>
                <td><span class="status ready">Tersedia</span></td>
                <td class="action">
                    <i class="fa fa-pen edit"></i>
                    <i class="fa fa-trash delete"></i>
                </td>
            </tr>

            <tr>
                <td>3</td>
                <td><img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" width="45"></td>
                <td>Kamera Canon EOS 1000D</td>
                <td>LAB-003</td>
                <td>Elektronik</td>
                <td>1 unit</td>
                <td><span class="status good">Baik</span></td>
                <td><span class="status ready">Tersedia</span></td>
                <td class="action">
                    <i class="fa fa-pen edit"></i>
                    <i class="fa fa-trash delete"></i>
                </td>
            </tr>

            <tr>
                <td>4</td>
                <td><img src="https://cdn-icons-png.flaticon.com/512/4322/4322780.png" width="45"></td>
                <td>Alat Praktikum Listrik</td>
                <td>LAB-004</td>
                <td>Alat Praktikum</td>
                <td>4 set</td>
                <td><span class="status good">Baik</span></td>
                <td><span class="status ready">Tersedia</span></td>
                <td class="action">
                    <i class="fa fa-pen edit"></i>
                    <i class="fa fa-trash delete"></i>
                </td>
            </tr>

            <tr>
                <td>5</td>
                <td><img src="https://cdn-icons-png.flaticon.com/512/2920/2920225.png" width="45"></td>
                <td>Mikroskop Binokuler</td>
                <td>LAB-005</td>
                <td>Alat Praktikum</td>
                <td>0 unit</td>
                <td><span class="status bad">Rusak</span></td>
                <td><span class="status notready">Tidak Tersedia</span></td>
                <td class="action">
                    <i class="fa fa-pen edit"></i>
                    <i class="fa fa-trash delete"></i>
                </td>
            </tr>

        </tbody>
    </table>

    <div class="pagination">
        <span><</span>
        <span class="active">1</span>
        <span>2</span>
        <span>3</span>
        <span>></span>
    </div>

</div>

@endsection