<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiveChatConversation;
use App\Models\LiveChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LiveChatController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['status' => ['nullable', Rule::in(['open', 'closed'])]]);
        $conversations = LiveChatConversation::query()->with('user:id,name,mobile')
            ->withCount(['messages as unread_count' => fn ($query) => $query->where('sender', 'visitor')->whereNull('read_at')])
            ->when($filters['status'] ?? 'open', fn ($query, $status) => $query->where('status', $status))
            ->latest('last_message_at')->paginate(20)->withQueryString();

        return view('admin.chat.index', ['conversations' => $conversations]);
    }

    public function show(LiveChatConversation $conversation)
    {
        $conversation->messages()->where('sender', 'visitor')->whereNull('read_at')->update(['read_at' => now()]);

        return view('admin.chat.show', ['conversation' => $conversation->load('user', 'messages.user')]);
    }

    public function messages(Request $request, LiveChatConversation $conversation)
    {
        $after = max(0, (int) $request->query('after', 0));
        $conversation->messages()->where('sender', 'visitor')->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json([
            'status' => $conversation->status,
            'messages' => $conversation->messages()->where('id', '>', $after)->orderBy('id')->limit(50)->get()
                ->map(fn (LiveChatMessage $message) => [
                    'id' => $message->id,
                    'sender' => $message->sender,
                    'body' => $message->body,
                    'time' => jdate($message->created_at, 'HH:mm'),
                ]),
        ]);
    }

    public function reply(Request $request, LiveChatConversation $conversation)
    {
        $data = $request->validate([
            'message' => ['nullable', 'string', 'min:1', 'max:2000'],
            'status' => ['required', Rule::in(['open', 'closed'])],
        ]);

        DB::transaction(function () use ($request, $conversation, $data) {
            if (filled($data['message'] ?? null)) {
                $message = $conversation->messages()->create([
                    'sender' => 'admin', 'user_id' => $request->user()->id,
                    'body' => trim($data['message']),
                ]);
                $conversation->update(['last_message_at' => $message->created_at]);
            }
            $conversation->update(['status' => $data['status']]);
        });

        return back()->with('success', 'گفتگو به‌روزرسانی شد.');
    }
}
