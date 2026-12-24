<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // Chưa cấu hình SMTP thì thư chỉ nằm trong log: báo lỗi thay vì báo đã gửi.
        if (app()->isProduction() && in_array(config('mail.default'), ['log', 'array'], true)) {
            return response()->json(['ok' => false], 503);
        }

        Mail::to(config('portfolio.contact_to'))->send(new ContactMessage($data));

        return response()->json(['ok' => true]);
    }
}
