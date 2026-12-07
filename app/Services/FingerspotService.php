<?php

namespace App\Services;

use App\Models\HrSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class FingerspotService
{
    public function __construct(
        protected AttendanceProcessorService $processor
    ) {}

    public function parseWebhookPayload(array $payload): ?array
    {
        $type = strtolower((string) ($payload['type'] ?? 'attlog'));

        if (isset($payload['data']) && is_array($payload['data'])) {
            $data = $payload['data'];
            if (isset($data['pin'], $data['scan'])) {
                return [
                    'type' => $type,
                    'cloud_id' => $payload['cloud_id'] ?? null,
                    'pin' => (string) $data['pin'],
                    'scan' => (string) $data['scan'],
                    'verify' => $data['verify'] ?? null,
                    'status_scan' => $data['status_scan'] ?? null,
                    'raw_payload' => $payload,
                ];
            }
        }

        if (isset($payload['pin'], $payload['scan'])) {
            return [
                'type' => $type,
                'cloud_id' => $payload['cloud_id'] ?? null,
                'pin' => (string) $payload['pin'],
                'scan' => (string) $payload['scan'],
                'verify' => $payload['verify'] ?? null,
                'status_scan' => $payload['status_scan'] ?? null,
                'raw_payload' => $payload,
            ];
        }

        return null;
    }

    public function syncAttendanceLogs(Carbon $startDate, Carbon $endDate, ?string $cloudId = null): array
    {
        $token = trim((string) HrSetting::getValue('fingerspot_api_token', ''));
        $cloudId = trim((string) ($cloudId ?: HrSetting::getValue('fingerspot_cloud_id', '')));
        $baseUrl = rtrim((string) HrSetting::getValue('fingerspot_api_base_url', 'https://developer.fingerspot.io/api'), '/');

        if ($token === '' || $cloudId === '') {
            return [
                'success' => false,
                'message' => 'API Token atau Cloud ID Fingerspot belum diisi di Pengaturan.',
                'synced' => 0,
            ];
        }

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(30)
            ->post("{$baseUrl}/get_attlog", [
                'trans_id' => (string) time(),
                'cloud_id' => $cloudId,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
            ]);

        if (! $response->successful()) {
            return [
                'success' => false,
                'message' => 'Gagal menghubungi API Fingerspot (HTTP ' . $response->status() . ').',
                'synced' => 0,
            ];
        }

        $json = $response->json();
        $rows = $json['data'] ?? [];
        if (! is_array($rows)) {
            $rows = [];
        }

        $synced = 0;
        foreach ($rows as $row) {
            if (! is_array($row) || empty($row['pin']) || empty($row['scan_date'] ?? $row['scan'] ?? null)) {
                continue;
            }

            $this->processor->ingestLog([
                'cloud_id' => $cloudId,
                'pin' => (string) $row['pin'],
                'scan' => (string) ($row['scan_date'] ?? $row['scan']),
                'verify' => $row['verify'] ?? null,
                'status_scan' => $row['status_scan'] ?? null,
                'raw_payload' => $row,
            ], 'api_sync');

            $synced++;
        }

        return [
            'success' => true,
            'message' => "Berhasil sinkronisasi {$synced} log absensi dari Fingerspot.",
            'synced' => $synced,
        ];
    }
}
