<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaLog;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function index()
    {
        $logs = WaLog::orderByDesc('created_at')->paginate(20);

        return view('admin.wa.index', compact('logs'));
    }

    public function testSend(Request $request)
    {
        $request->validate([
            'nomor_wa' => 'required|string|max:20',
            'pesan' => 'required|string|max:1000',
        ]);

        $ok = WhatsAppService::sendMessage(
            $request->nomor_wa,
            $request->pesan
        );

        $log = WaLog::latest()->first();

        if ($ok) {
            return back()->with('success', 'Pesan terkirim ke Fonnte. Cek HP tujuan & status di bawah. Request ID: '.($log->request_id ?? '-'));
        }

        return back()->with('error', 'Gagal kirim: '.($log->error_message ?? 'Unknown'));
    }
}
