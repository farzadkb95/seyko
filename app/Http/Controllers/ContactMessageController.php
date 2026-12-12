<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function store(Request $request)
    {
        $request->merge(['mobile' => fa_to_en((string) $request->input('mobile'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'mobile' => ['nullable', 'required_without:email', 'regex:/^09\d{9}$/'],
            'email' => ['nullable', 'required_without:mobile', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
        ]);
        $data['status'] = 'new';
        ContactMessage::create($data);

        return back()->with('success', 'پیام شما با موفقیت ثبت شد. از طریق راه ارتباطی ثبت‌شده پاسخ می‌دهیم.');
    }
}
