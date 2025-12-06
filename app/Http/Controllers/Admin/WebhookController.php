<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebhookLog;
use App\Services\WebhookProcessor;

class WebhookController extends Controller
{
    public function index()
    {
        $logs = WebhookLog::latest()->paginate(25);

        return view('admin.webhooks.index', compact('logs'));
    }

    public function replay(WebhookLog $webhookLog, WebhookProcessor $processor)
    {
        $processor->replay($webhookLog);

        return back()->with('status', 'Webhook replayed & reprocessed.');
    }
}
