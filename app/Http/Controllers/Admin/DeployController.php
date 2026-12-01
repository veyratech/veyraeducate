<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class DeployController extends Controller
{
    /**
     * Endpoint webhook untuk trigger auto-deploy.
     * Dipanggil oleh GitHub setiap push ke branch yang dikonfigurasi.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $secret = Config::get('deploy.secret');

        if (! empty($secret)) {
            $received = $request->header('X-Webhook-Secret') ?? $request->input('secret');

            if ($received !== $secret) {
                Log::warning('Deploy webhook: unauthorized attempt', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized — secret tidak cocok.',
                ], 403);
            }
        }

        $payload = $request->all();
        $branch = $payload['ref'] ?? 'refs/heads/main';
        $branchName = last(explode('/', $branch));
        $sha = $payload['head_commit']['id'] ?? $payload['after'] ?? 'unknown';

        $allowedBranches = Config::get('deploy.allowed_branches', ['main']);
        if (! in_array($branchName, $allowedBranches)) {
            return response()->json([
                'status' => 'skipped',
                'message' => "Branch '{$branchName}' tidak termasuk allowed_branches.",
                'branch' => $branchName,
                'sha' => substr($sha, 0, 8),
            ]);
        }

        // Tulis file trigger agar scheduler bisa membaca nanti
        $triggerPath = storage_path('deploy-trigger.json');
        $triggerData = [
            'triggered_at' => now()->toIso8601String(),
            'branch' => $branchName,
            'sha' => $sha,
            'payload' => $payload,
        ];
        file_put_contents(
            $triggerPath,
            json_encode($triggerData, JSON_PRETTY_PRINT),
            LOCK_EX
        );

        Log::info('Deploy webhook received', ['branch' => $branchName, 'sha' => substr($sha, 0, 8)]);

        return response()->json([
            'status' => 'queued',
            'message' => 'Deploy diterima, akan diproses dalam ≤1 menit oleh scheduler.',
            'branch' => $branchName,
            'sha' => substr($sha, 0, 8),
        ]);
    }

    /**
     * Tampilkan info endpoint webhook.
     */
    public function info(): JsonResponse
    {
        $baseUrl = config('app.url', 'https://educate.veyracreative.site');
        $webhookUrl = rtrim($baseUrl, '/') . '/deploy/webhook';
        $hasSecret = ! empty(config('deploy.secret'));

        return response()->json([
            'webhook_url' => $webhookUrl,
            'secret_configured' => $hasSecret,
            'allowed_branches' => config('deploy.allowed_branches', ['main']),
            'deploy_path' => config('deploy.path', base_path()),
            'commands' => [
                'generate_secret' => 'php artisan deploy:secret',
                'show_info' => 'php artisan deploy:info',
                'trigger_now' => 'php artisan deploy:run',
            ],
        ]);
    }
}
