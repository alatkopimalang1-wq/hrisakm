<?php

namespace App\Http\Controllers;

use App\Models\HrSetting;
use App\Services\AttendanceProcessorService;
use App\Services\FingerspotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FingerspotWebhookController extends Controller
{
    public function handle(
        Request $request,
        FingerspotService $fingerspot,
        AttendanceProcessorService $processor
    ): JsonResponse {
        $expectedSecret = trim((string) HrSetting::getValue('fingerspot_webhook_secret', ''));
        if ($expectedSecret !== '') {
            $providedSecret = (string) ($request->header('X-Webhook-Secret') ?: $request->query('secret', ''));
            if (! hash_equals($expectedSecret, $providedSecret)) {
                return response()->json(['status' => 'unauthorized'], 401);
            }
        }

        $parsed = $fingerspot->parseWebhookPayload($request->all());
        if (! $parsed) {
            return response()->json([
                'status' => 'ignored',
                'message' => 'Payload does not contain attendance scan data.',
            ], 200);
        }

        $log = $processor->ingestLog($parsed, 'webhook');

        return response()->json([
            'status' => 'ok',
            'log_id' => $log->id,
            'employee_matched' => $log->employee_id !== null,
        ]);
    }
}
