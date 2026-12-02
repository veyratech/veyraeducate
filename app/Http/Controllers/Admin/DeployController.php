<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class DeployController
{
    public function __invoke(Request $request)
    {
        return response()->json(['status' => 'ok', 'message' => 'Webhook received']);
    }

    public function info(Request $request)
    {
        return response()->json(['status' => 'ok', 'url' => '/deploy/webhook']);
    }
}