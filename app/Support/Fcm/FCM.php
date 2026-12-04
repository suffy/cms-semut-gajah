<?php

namespace App\Support\Fcm;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Pengganti ringan untuk brozot/laravel-fcm (paket sudah abandoned dan tidak
 * mendukung Laravel 13 / PHP 8.6). API-nya dibuat sama: FCM::sendTo(...).
 *
 * Konfigurasi tetap memakai config/fcm.php (FCM_SERVER_KEY, dst).
 *
 * CATATAN: endpoint ini adalah FCM Legacy HTTP API, sama seperti sebelumnya.
 * Google sudah menonaktifkan Legacy API; untuk benar-benar mengirim notifikasi
 * perlu migrasi ke FCM HTTP v1 (service account).
 */
class FCM
{
    private const CHUNK = 1000;

    /**
     * @param  string|array<int, string|null>  $to
     */
    public static function sendTo($to, ?array $options = null, ?array $notification = null, ?array $data = null): DownstreamResponse
    {
        $response = new DownstreamResponse();

        $tokens = is_array($to) ? array_values(array_filter($to)) : [$to];
        if (count($tokens) === 0) {
            return $response;
        }

        $config = config('fcm.http');

        foreach (array_chunk($tokens, self::CHUNK) as $chunk) {
            $payload = array_filter([
                'registration_ids' => is_array($to) ? $chunk : null,
                'to'               => is_array($to) ? null : $chunk[0],
                'notification'     => $notification,
                'data'             => $data,
            ] + ($options ?? []), fn ($v) => $v !== null && $v !== []);

            try {
                $result = Http::withHeaders([
                    'Authorization' => 'key=' . ($config['server_key'] ?? ''),
                ])
                    ->timeout((int) ($config['timeout'] ?? 30))
                    ->post($config['server_send_url'] ?? 'https://fcm.googleapis.com/fcm/send', $payload);

                $response->merge($result->json() ?? [], count($chunk));
            } catch (Throwable $e) {
                $response->merge([], count($chunk));

                if (config('fcm.log_enabled')) {
                    Log::warning('FCM send failed: ' . $e->getMessage());
                }
            }
        }

        return $response;
    }
}
