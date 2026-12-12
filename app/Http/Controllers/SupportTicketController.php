<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportTicketController extends Controller
{
    public function index(Request $request)
    {
        return view('front.account.support.index', [
            'tickets' => $request->user()->supportTickets()->with('order:id,number')->latest('last_reply_at')->paginate(10),
            'orders' => $request->user()->orders()->latest()->limit(20)->get(['id', 'number']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
            'order_number' => ['nullable', 'string', 'max:30'],
        ]);

        $user = $request->user();
        $order = null;
        if (! empty($data['order_number'])) {
            $order = $user->orders()->where('number', $data['order_number'])->first();
            if (! $order) {
                return back()->withErrors(['order_number' => 'سفارش انتخاب‌شده متعلق به حساب شما نیست.'])->withInput();
            }
        }

        $ticket = DB::transaction(function () use ($data, $user, $order) {
            $ticket = $user->supportTickets()->create([
                'number' => SupportTicket::generateNumber(),
                'order_id' => $order?->id,
                'subject' => $data['subject'],
                'status' => 'open',
                'last_reply_at' => now(),
            ]);
            $ticket->messages()->create(['user_id' => $user->id, 'body' => $data['message']]);

            return $ticket;
        });

        return redirect()->route('account.support.show', $ticket->number)->with('success', 'درخواست پشتیبانی ثبت شد.');
    }

    public function show(Request $request, SupportTicket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 404);

        return view('front.account.support.show', [
            'ticket' => $ticket->load('messages.user', 'order:id,number'),
        ]);
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 404);
        $data = $request->validate(['message' => ['required', 'string', 'min:2', 'max:5000']]);

        DB::transaction(function () use ($request, $ticket, $data) {
            $ticket->messages()->create(['user_id' => $request->user()->id, 'body' => $data['message']]);
            $ticket->update(['status' => 'open', 'last_reply_at' => now()]);
        });

        return back()->with('success', 'پاسخ شما ثبت شد.');
    }
}
