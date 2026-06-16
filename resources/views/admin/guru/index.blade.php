@extends('layouts.admin')

@section('title','Manajemen Guru')
@section('header','Manajemen Guru')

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
    background:#6f42c1;
    color:white;
    padding:10px 18px;
    border:none;
    border-radius:8px;
    font-weight:500;
    text-decoration:none;
}

/* search */
.search-box{
    margin:20px 0;
}
.search-box input{
    width:350px;
    padding:10px 15px;
    border:1px solid #e0e0e0;
    border-radius:8px;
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

/* status badge */
.badge-status{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:500;
}
.active{background:#e8f7ee;color:#1cc88a}
.inactive{background:#fdeaea;color:#e74a3b}

/* aksi button */
.action i{
    padding:8px;
    border-radius:8px;
    margin-right:6px;
    cursor:pointer;
}
.edit{background:#eaf1ff;color:#4e73df}
.reset{background:#fff4e5;color:#f6a623}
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
.pagination .active-page{
    background:#6f42c1;
    color:white;
}
</style>

<div class="card-box">

    <div style="display:flex;justify-content:space-between;align-items:center">
        <h3>Manajemen Guru</h3>
        <a href="/guru/create" class="btn-primary">+ Tambah Guru</a>
    </div>

    <div class="search-box">
        <input type="text" placeholder="Cari nama guru atau NIK/NIP...">
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>NIK/NIP</th>
                <th>No. WhatsApp</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @for($i=1;$i<=5;$i++)
        <tr>
            <td>{{ $i }}</td>
            <td>Nama Guru {{ $i }}</td>
            <td>19890910200000{{ $i }}</td>
            <td>08123456789{{ $i }}</td>
            <td><span class="badge-status active">Aktif</span></td>

            <td class="action">

                <!-- EDIT -->
                <a href="{{ route('guru.edit',$i) }}">
                    <i class="fa fa-pen edit"></i>
                </a>

                <!-- RESET PASSWORD -->
                <a href="{{ route('guru.reset.password',$i) }}">
                    <i class="fa fa-key reset"></i>
                </a>

                <!-- DELETE -->
                <form action="{{ route('guru.delete',$i) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="border:none;background:none">
                        <i class="fa fa-trash delete"></i>
                    </button>
                </form>

            </td>
        </tr>
        @endfor

        </tbody>
    </table>

    <div class="pagination">
        <span><</span>
        <span class="active-page">1</span>
        <span>2</span>
        <span>3</span>
        <span>></span>
    </div>

</div>

@endsection