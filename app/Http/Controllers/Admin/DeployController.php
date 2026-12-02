<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class DeployController
{
    public function __invoke(Request $request)
    {
        // Ambil secret dari env
        $secret = getenv('DEPLOY_WEBHOOK_SECRET');
        if ($secret === false || empty($secret)) {
            $secret = '';
        }

        // Validasi secret
        if (!empty($secret)) {
            $received = $request->header('X-Webhook-Secret') ?? $request->input('secret', '');
            if ($received !== $secret) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }
        }

        // Parse payload
        $payload = $request->all();
        $branch = $payload['ref'] ?? 'refs/heads/main';
        $branchName = last(explode('/', $branch));
        
        $sha = $payload['head_commit']['id']
            ?? $payload['after']
            ?? 'unknown';
        $sha = (string)$sha;

        // Tentukan path trigger — gunakan base_path() untuk absolut
        $basePath = base_path();
        $triggerPath = $basePath . '/storage/deploy-trigger.json';

        // Pastikan folder ada
        $dir = dirname($triggerPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        // Tulis trigger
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
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menulis trigger file ke ' . $triggerPath,
            ], 500);
        }

        return response()->json([
            'status' => 'queued',
            'message' => 'Deploy diterima.',
            'branch' => $branchName,
            'sha' => substr($sha, 0, 8),
            'trigger_path' => $triggerPath,
            'written_bytes' => $written,
        ]);
    }

    public function info(Request $request)
    {
        return response()->json([
            'webhook_url' => '/deploy/webhook',
            'secret_configured' => !empty(getenv('DEPLOY_WEBHOOK_SECRET')),
        ]);
    }
}