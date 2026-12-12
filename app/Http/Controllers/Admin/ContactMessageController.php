<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['status' => ['nullable', Rule::in(['new', 'read', 'replied'])]]);
        $messages = ContactMessage::query()
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.contact.index', ['messages' => $messages]);
    }

    public function show(ContactMessage $contactMessage)
    {
        if ($contactMessage->status === 'new') {
            $contactMessage->update(['status' => 'read']);
        }

        return view('admin.contact.show', ['contactMessage' => $contactMessage]);
    }

    public function update(Request $request, ContactMessage $contactMessage)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['read', 'replied'])]]);
        $contactMessage->update($data);

        return back()->with('success', 'وضعیت پیام ذخیره شد.');
    }
}
