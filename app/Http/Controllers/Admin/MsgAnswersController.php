<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MsgAnswersController extends Controller
{
    public function messages() {
        $Msgs = Message::query()->orderByDesc('created_at')->paginate(25);

        return view('admin.messages', compact('Msgs'));
    }
}
