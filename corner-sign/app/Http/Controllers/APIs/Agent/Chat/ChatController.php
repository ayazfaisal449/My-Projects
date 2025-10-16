<?php

namespace App\Http\Controllers\Agent\Chat;

use App\Http\Controllers\Controller;

class ChatController extends Controller
{
    public function chat(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        return view('agent.chat.index');
    }
}
