<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AIChatSession;
use Illuminate\View\View;

class AIChatLogController extends Controller
{
    public function index(): View
    {
        return view('admin.ai-chats.index', [
            'sessions' => AIChatSession::with(['user', 'messages'])->latest()->paginate(10),
        ]);
    }
}

