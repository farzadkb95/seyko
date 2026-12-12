<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(SupportTicket::STATUSES))],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $tickets = SupportTicket::query()->with('user:id,name,mobile', 'order:id,number')
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('number', 'like', '%'.$term.'%')
                ->orWhere('subject', 'like', '%'.$term.'%')
                ->orWhereHas('user', fn ($u) => $u->where('mobile', 'like', '%'.fa_to_en($term).'%'))))
            ->latest('last_reply_at')->paginate(20)->withQueryString();

        return view('admin.support.index', ['tickets' => $tickets]);
    }

    public function show(SupportTicket $ticket)
    {
        return view('admin.support.show', [
            'ticket' => $ticket->load('user', 'order', 'messages.user'),
        ]);
    }

    public function update(Request $request, SupportTicket $ticket)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(SupportTicket::STATUSES))],
            'message' => ['nullable', 'string', 'min:2', 'max:5000'],
        ]);

        DB::transaction(function () use ($request, $ticket, $data) {
            if (filled($data['message'] ?? null)) {
                $ticket->messages()->create([
                    'user_id' => $request->user()->id,
                    'is_admin' => true,
                    'body' => $data['message'],
                ]);
                $data['last_reply_at'] = now();
            }
            $ticket->update(collect($data)->only(['status', 'last_reply_at'])->all());
        });

        return back()->with('success', 'درخواست پشتیبانی به‌روزرسانی شد.');
    }
}
