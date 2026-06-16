@extends('layouts.admin')
@section('title', 'Log WhatsApp')
@section('header', 'Log & Tes WhatsApp (Fonnte)')

@section('content')
<style>
.card-box{background:white;padding:25px;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,.05);margin-bottom:20px}
.info{background:#e3f2fd;border-left:4px solid #1e73e8;padding:14px;border-radius:8px;font-size:13px;color:#0d47a1;margin-bottom:20px;line-height:1.6}
.alert{padding:12px 16px;border-radius:8px;margin-bottom:15px;font-size:14px}
.alert-success{background:#d4edda;color:#155724}
.alert-error{background:#fdeaea;color:#e74a3b}
.form-grid{display:grid;grid-template-columns:1fr 2fr auto;gap:12px;align-items:end}
input,textarea{padding:10px;border:1px solid #ddd;border-radius:8px;width:100%}
.btn{background:#1e73e8;color:white;border:none;padding:11px 20px;border-radius:8px;font-weight:600;cursor:pointer}
table{width:100%;border-collapse:collapse;font-size:13px}
th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
th{background:#f6f7fb;color:#666}
.ok{color:#1cc88a;font-weight:600}
.fail{color:#e74a3b;font-weight:600}
</style>

<div class="info">
    <b>Penting:</b> Notifikasi dikirim <b>dari</b> nomor device Fonnte Anda (<b>089636129769</b>)
    <b>ke nomor WhatsApp guru</b> yang terdaftar di Manajemen Guru — <b>bukan</b> ke chat admin di dashboard Fonnte.<br>
    Jika pesan tidak muncul, buka chat dari <b>089636129769</b> di HP guru, atau cek folder <b>Permintaan Pesan</b> di WhatsApp.
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="card-box">
    <h3 style="margin-bottom:15px;color:#123a6b;">Kirim Pesan Uji Coba</h3>
    <form method="POST" action="{{ route('admin.wa.test') }}">
        @csrf
        <div class="form-grid">
            <div>
                <label style="font-size:12px;font-weight:600">Nomor Tujuan (08...)</label>
                <input type="text" name="nomor_wa" placeholder="085185433639" value="{{ old('nomor_wa', '085185433639') }}" required>
            </div>
            <div>
                <label style="font-size:12px;font-weight:600">Pesan</label>
                <textarea name="pesan" rows="2" required>{{ old('pesan', 'Tes notifikasi Sistem Peminjaman Lab SMK.') }}</textarea>
            </div>
            <button type="submit" class="btn">Kirim Tes</button>
        </div>
    </form>
</div>

<div class="card-box">
    <h3 style="margin-bottom:15px;color:#123a6b;">Riwayat Pengiriman (wa_logs)</h3>
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Tujuan</th>
                <th>Status</th>
                <th>Proses Fonnte</th>
                <th>Request ID</th>
                <th>Detail / Pesan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td><b>{{ $log->nomor_wa }}</b></td>
                    <td class="{{ $log->status === 'success' ? 'ok' : 'fail' }}">{{ strtoupper($log->status) }}</td>
                    <td>{{ $log->process_status ?? '-' }}</td>
                    <td><code>{{ $log->request_id ?? '-' }}</code></td>
                    <td style="max-width:280px;word-break:break-word">
                        <small>{{ Str::limit($log->error_message ?? '-', 80) }}</small><br>
                        <small style="color:#888">{{ Str::limit($log->pesan, 60) }}</small>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:#888;padding:30px">Belum ada log pengiriman.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:20px">{{ $logs->links() }}</div>
</div>
@endsection
