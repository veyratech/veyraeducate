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

        // Simpan trigger — coba beberapa path
        $triggerPaths = [
            '/tmp/veyra-deploy-trigger.json',
            storage_path('deploy-trigger.json'),
        ];

        $triggerData = [
            'triggered_at' => date('c'),
            'branch' => $branchName,
            'sha' => $sha,
            'source' => 'github_webhook',
        ];

        $triggerPath = null;
        foreach ($triggerPaths as $path) {
            $dir = dirname($path);
            if (is_writable($dir) || @mkdir($dir, 0777, true)) {
                if (@file_put_contents($path, json_encode($triggerData, JSON_PRETTY_PRINT), LOCK_EX)) {
                    $triggerPath = $path;
                    break;
                }
            }
        }

        return response()->json([
            'status' => 'queued',
            'message' => 'Deploy diterima.',
            'branch' => $branchName,
            'sha' => substr($sha, 0, 8),
            'trigger_path' => $triggerPath ?? 'UNKNOWN',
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