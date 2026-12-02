<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class DeployController
{
    public function __invoke(Request $request)
    {
        // Step 1: Ambil secret dari env langsung (bukan config)
        $secret = getenv('DEPLOY_WEBHOOK_SECRET');
        if ($secret === false || empty($secret)) {
            $secret = '';
        }

        // Step 2: Validasi secret
        if (!empty($secret)) {
            $received = $request->header('X-Webhook-Secret') ?? $request->input('secret', '');
            if ($received !== $secret) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }
        }

        // Step 3: Parse payload
        $payload = $request->all();
        $branch = $payload['ref'] ?? 'refs/heads/main';
        $branchName = last(explode('/', $branch));
        
        $sha = $payload['head_commit']['id']
            ?? $payload['after']
            ?? 'unknown';
        $sha = (string)$sha;

        // Step 4: Simpan trigger
        $triggerPath = '/tmp/veyra-deploy-trigger.json';
        $triggerData = [
            'triggered_at' => date('c'),
            'branch' => $branchName,
            'sha' => $sha,
        ];

        file_put_contents(
            $triggerPath,
            json_encode($triggerData, JSON_PRETTY_PRINT),
            LOCK_EX
        );

        return response()->json([
            'status' => 'queued',
            'message' => 'Deploy diterima.',
            'branch' => $branchName,
            'sha' => substr($sha, 0, 8),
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