<?php

namespace App\Services;

use App\Models\WaLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public static function normalizePhone(string $nomorWa): string
    {
        $digits = preg_replace('/\D/', '', trim($nomorWa));

        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        } elseif (str_starts_with($digits, '8') && ! str_starts_with($digits, '0')) {
            $digits = '0'.$digits;
        }

        return $digits;
    }

    public static function sendMessage(string $nomorWa, string $pesan): bool
    {
        $target = self::normalizePhone($nomorWa);

        if (strlen($target) < 10 || ! str_starts_with($target, '0')) {
            self::logAttempt($nomorWa, $pesan, 'failed', 'Nomor WhatsApp tidak valid.', null, null);

            return false;
        }

        $token = trim((string) config('services.whatsapp.token'));
        $url = config('services.whatsapp.url', 'https://api.fonnte.com/send');

        if ($token === '' || empty($url)) {
            self::logAttempt($target, $pesan, 'success', '[MOCK MODE] Token kosong.', null, 'mock');

            return true;
        }

        try {
            $response = Http::timeout(30)
                ->withHeaders(['Authorization' => $token])
                ->asForm()
                ->post($url, [
                    'target' => $target,
                    'message' => $pesan,
                    'countryCode' => '62',
                ]);

            $body = $response->json();
            $apiOk = $response->successful()
                && is_array($body)
                && ($body['status'] ?? $body['Status'] ?? false) === true;

            $requestId = is_array($body) ? (string) ($body['requestid'] ?? '') : '';
            $process = is_array($body) ? (string) ($body['process'] ?? '') : '';
            $detail = is_array($body)
                ? (string) ($body['detail'] ?? json_encode($body))
                : $response->body();

            if ($apiOk) {
                self::logAttempt($target, $pesan, 'success', $detail, $requestId, $process);

                return true;
            }

            $reason = is_array($body)
                ? (string) ($body['reason'] ?? $body['detail'] ?? json_encode($body))
                : $response->body();

            Log::warning("WhatsApp Fonnte gagal ke {$target}: {$reason}");
            self::logAttempt($target, $pesan, 'failed', "HTTP {$response->status()} - {$reason}", $requestId, $process);

            return false;
        } catch (\Exception $e) {
            Log::error("WhatsApp exception ke {$target}: ".$e->getMessage());
            self::logAttempt($target, $pesan, 'failed', 'Exception: '.$e->getMessage(), null, null);

            return false;
        }
    }

    private static function logAttempt(
        string $nomor,
        string $pesan,
        string $status,
        ?string $detail,
        ?string $requestId,
        ?string $process
    ): void {
        WaLog::create([
            'nomor_wa' => $nomor,
            'pesan' => $pesan,
            'status' => $status,
            'error_message' => $detail,
            'request_id' => $requestId ?: null,
            'process_status' => $process ?: null,
        ]);
    }
}
