<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeployController
{
    public function __invoke(Request $request): JsonResponse
    {
        $secret = getenv('DEPLOY_WEBHOOK_SECRET');
        if ($secret === false) {
            $secret = config('deploy.secret', '');
        }

        // Verifikasi secret (bisa kosong untuk testing lokal)
        if (!empty($secret)) {
            $received = (string)($request->header('X-Webhook-Secret') ?? $request->input('secret', ''));
            if ($received !== $secret) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }
        }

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

        // Simpan ke file trigger di /tmp agar lebih reliable
        $triggerPath = '/tmp/veyra-deploy-trigger.json';
        $triggerData = [
            'triggered_at' => date('c'),
            'branch' => $branchName,
            'sha' => $sha,
            'source' => 'github_webhook',
        ];

        $written = @file_put_contents(
            $triggerPath,
            json_encode($triggerData, JSON_PRETTY_PRINT),
            LOCK_EX
        );

        if ($written === false) {
            // Fallback ke storage jika /tmp gagal
            $triggerPath = storage_path('deploy-trigger.json');
            @mkdir(dirname($triggerPath), 0777, true);
            $written = @file_put_contents(
                $triggerPath,
                json_encode($triggerData, JSON_PRETTY_PRINT),
                LOCK_EX
            );
        }

        return response()->json([
            'status' => 'queued',
            'message' => 'Deploy diterima, akan diproses dalam ≤1 menit.',
            'branch' => $branchName,
            'sha' => substr($sha, 0, 8),
            'trigger_path' => $triggerPath,
        ], 200);
    }

    public function info(): JsonResponse
    {
        $baseUrl = config('app.url', 'https://educate.veyracreative.site');
        $hasSecret = !empty(config('deploy.secret', ''));

        return response()->json([
            'webhook_url' => rtrim($baseUrl, '/') . '/deploy/webhook',
            'secret_configured' => $hasSecret,
            'allowed_branches' => config('deploy.allowed_branches', ['main']),
        ]);
    }
}
