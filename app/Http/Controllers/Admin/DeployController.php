<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class DeployController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // Ambil secret langsung dari env (lebih reliable dari config)
        $secret = getenv('DEPLOY_WEBHOOK_SECRET');
        if ($secret === false) {
            $secret = config('deploy.secret', '');
        }

        // Verifikasi secret
        if (!empty($secret)) {
            $received = $request->header('X-Webhook-Secret') ?? $request->input('secret');
            if ($received !== $secret) {
                Log::warning('Deploy webhook: unauthorized attempt from ' . $request->ip());
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }
        }

        // Ekstrak data dari payload
        $payload = $request->all();
        $branch = $payload['ref'] ?? 'refs/heads/main';
        $branchName = last(explode('/', $branch));
        $sha = $payload['head_commit']['id'] ?? $payload['after'] ?? 'unknown';

        // Validasi branch
        $allowedBranches = explode(',', config('deploy.allowed_branches', 'main'));
        $allowedBranches = array_map('trim', $allowedBranches);
        
        if (!in_array($branchName, $allowedBranches)) {
            return response()->json([
                'status' => 'skipped',
                'message' => "Branch '{$branchName}' tidak diizinkan.",
                'branch' => $branchName,
            ]);
        }

        // Simpan trigger ke file
        $triggerPath = storage_path('deploy-trigger.json');
        $triggerData = [
            'triggered_at' => now()->toIso8601String(),
            'branch' => $branchName,
            'sha' => $sha,
            'payload' => $payload,
        ];

        try {
            $written = file_put_contents(
                $triggerPath,
                json_encode($triggerData, JSON_PRETTY_PRINT),
                LOCK_EX
            );

            if ($written === false) {
                throw new \RuntimeException('Gagal menulis trigger file');
            }

            Log::info('Deploy webhook received', [
                'branch' => $branchName,
                'sha' => substr($sha, 0, 8),
                'path' => $triggerPath,
            ]);

            return response()->json([
                'status' => 'queued',
                'message' => 'Deploy diterima, akan diproses dalam ≤1 menit.',
                'branch' => $branchName,
                'sha' => substr((string)$sha, 0, 8),
            ]);
        } catch (\Throwable $e) {
            Log::error('Deploy webhook failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function info(): JsonResponse
    {
        $baseUrl = config('app.url', 'https://educate.veyracreative.site');
        $hasSecret = !empty(config('deploy.secret', ''));

        return response()->json([
            'webhook_url' => rtrim($baseUrl, '/') . '/deploy/webhook',
            'secret_configured' => $hasSecret,
            'allowed_branches' => config('deploy.allowed_branches', ['main']),
            'commands' => [
                'generate_secret' => 'php artisan deploy:secret',
                'show_info' => 'php artisan deploy:info',
            ],
        ]);
    }
}
