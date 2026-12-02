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
        try {
            // Ambil secret dari config (after cache) atau env fallback
            $secret = config('deploy.secret', '');
            if (empty($secret)) {
                $envSecret = getenv('DEPLOY_WEBHOOK_SECRET');
                if ($envSecret !== false) {
                    $secret = (string)$envSecret;
                }
            }

            // Verifikasi secret (allow empty = no auth mode for local testing)
            if (!empty($secret)) {
                $received = (string)($request->header('X-Webhook-Secret') ?? $request->input('secret', ''));
                if ($received !== $secret) {
                    Log::warning('Deploy webhook: unauthorized attempt from ' . $request->ip());
                    return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
                }
            }

            // Parse payload - support multiple GitHub webhook formats
            $payload = $request->all();
            $branch = $payload['ref'] ?? $payload['branch'] ?? 'refs/heads/main';
            $branchName = last(explode('/', $branch));
            
            $sha = $payload['head_commit']['id']
                ?? $payload['after']
                ?? $payload['after_sha']
                ?? $payload['after_id']
                ?? 'unknown';
            $sha = (string)$sha;

            // Validate branch
            $allowedRaw = config('deploy.allowed_branches', 'main');
            $allowedBranches = array_map('trim', explode(',', (string)$allowedRaw));
            
            if (!in_array($branchName, $allowedBranches)) {
                return response()->json([
                    'status' => 'skipped',
                    'message' => "Branch '{$branchName}' tidak diizinkan.",
                    'branch' => $branchName,
                ]);
            }

            // Write trigger file
            $triggerPath = storage_path('deploy-trigger.json');
            $triggerData = [
                'triggered_at' => now()->toIso8601String(),
                'branch' => $branchName,
                'sha' => $sha,
                'source' => 'github_webhook',
                'commits' => $payload['commits'] ?? [],
            ];

            $written = @file_put_contents(
                $triggerPath,
                json_encode($triggerData, JSON_PRETTY_PRINT),
                LOCK_EX
            );

            if ($written === false) {
                throw new \RuntimeException("Gagal menulis trigger file ke {$triggerPath}");
            }

            Log::info('Deploy webhook received', [
                'branch' => $branchName,
                'sha' => substr($sha, 0, 8),
                'path' => $triggerPath,
            ]);

            return response()->json([
                'status' => 'queued',
                'message' => 'Deploy diterima, akan diproses dalam ≤1 menit oleh scheduler.',
                'branch' => $branchName,
                'sha' => substr($sha, 0, 8),
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Deploy webhook failed: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function info(): JsonResponse
    {
        try {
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
        } catch (\Throwable $e) {
            Log::error('Deploy info failed: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Service unavailable'], 503);
        }
    }
}
