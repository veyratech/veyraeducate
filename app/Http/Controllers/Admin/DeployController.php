<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class DeployController
{
    public function __invoke(Request $request)
    {
        // Ambil secret dari config atau env
        $secret = Config::get('deploy.secret', '');
        if (empty($secret)) {
            $secret = getenv('DEPLOY_WEBHOOK_SECRET');
        }

        // Validasi secret (optional - skip jika kosong untuk testing)
        if (!empty($secret)) {
            $received = $request->header('X-Webhook-Secret') ?? $request->input('secret');
            if ($received !== $secret) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }
        }

        // Parse payload GitHub webhook
        $payload = $request->all();
        $branch = $payload['ref'] ?? $payload['branch'] ?? 'refs/heads/main';
        $branchName = last(explode('/', $branch));
        
        $sha = $payload['head_commit']['id']
            ?? $payload['after']
            ?? $payload['after_sha']
            ?? $payload['after_id']
            ?? 'unknown';
        $sha = (string)$sha;

        // Validasi branch
        $allowedRaw = Config::get('deploy.allowed_branches', 'main');
        $allowedBranches = array_map('trim', explode(',', (string)$allowedRaw));
        
        if (!in_array($branchName, $allowedBranches)) {
            return response()->json([
                'status' => 'skipped',
                'message' => "Branch '{$branchName}' tidak diizinkan.",
                'branch' => $branchName,
            ]);
        }

        // Simpan trigger ke /tmp (lebih reliable daripada storage)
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
            'message' => 'Deploy diterima, akan diproses dalam ≤1 menit oleh scheduler.',
            'branch' => $branchName,
            'sha' => substr($sha, 0, 8),
            'trigger_path' => $triggerPath,
        ], 200);
    }

    public function info(Request $request)
    {
        $baseUrl = Config::get('app.url', 'https://educate.veyracreative.site');
        $hasSecret = !empty(Config::get('deploy.secret', ''));

        return response()->json([
            'webhook_url' => rtrim($baseUrl, '/') . '/deploy/webhook',
            'secret_configured' => $hasSecret,
            'allowed_branches' => Config::get('deploy.allowed_branches', ['main']),
            'commands' => [
                'generate_secret' => 'php artisan deploy:secret',
                'show_info' => 'php artisan deploy:info',
            ],
        ]);
    }
}