<?php

namespace App\Http\Controllers;

use App\Models\LiveChatConversation;
use App\Models\LiveChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LiveChatController extends Controller
{
    public function start(Request $request)
    {
        $request->merge(['mobile' => fa_to_en((string) $request->input('mobile'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'mobile' => ['nullable', 'regex:/^09\d{9}$/'],
            'message' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        $token = (string) $request->session()->get('live_chat_token');
        $conversation = $token ? LiveChatConversation::where('token', $token)->where('status', 'open')->first() : null;
        if (! $conversation) {
            $conversation = LiveChatConversation::create([
                'token' => (string) Str::uuid(),
                'user_id' => $request->user()?->id,
                'visitor_name' => $data['name'],
                'visitor_mobile' => $data['mobile'] ?? null,
                'status' => 'open',
            ]);
            $request->session()->put('live_chat_token', $conversation->token);
        }

        $this->saveMessage($conversation, 'visitor', $data['message'], $request->user()?->id);

        return response()->json(['conversation' => ['status' => $conversation->status], 'messages' => $this->messages($conversation, 0)]);
    }

    public function poll(Request $request)
    {
        $conversation = $this->currentConversation($request);
        if (! $conversation) {
            return response()->json(['conversation' => null, 'messages' => []]);
        }

        $after = max(0, (int) $request->query('after', 0));
        $conversation->messages()->where('sender', 'admin')->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json([
            'conversation' => ['status' => $conversation->status],
            'messages' => $this->messages($conversation, $after),
        ]);
    }

    public function send(Request $request)
    {
        $conversation = $this->currentConversation($request);
        abort_unless($conversation, 404);
        abort_if($conversation->status !== 'open', 409, 'گفتگو بسته شده است. گفتگوی تازه‌ای شروع کنید.');

        $data = $request->validate(['message' => ['required', 'string', 'min:1', 'max:2000']]);
        $this->saveMessage($conversation, 'visitor', $data['message'], $request->user()?->id);

        return response()->json(['ok' => true]);
    }

    public function close(Request $request)
    {
        $conversation = $this->currentConversation($request);
        abort_unless($conversation, 404);
        $conversation->update(['status' => 'closed']);
        $request->session()->forget('live_chat_token');

        return response()->json(['ok' => true]);
    }

    private function currentConversation(Request $request): ?LiveChatConversation
    {
        $token = $request->session()->get('live_chat_token');

        return $token ? LiveChatConversation::where('token', $token)->first() : null;
    }

    private function saveMessage(LiveChatConversation $conversation, string $sender, string $body, ?int $userId): void
    {
        $message = $conversation->messages()->create(['sender' => $sender, 'body' => trim($body), 'user_id' => $userId]);
        $conversation->update(['last_message_at' => $message->created_at, 'status' => 'open']);
    }

    private function messages(LiveChatConversation $conversation, int $after): array
    {
        return $conversation->messages()->where('id', '>', $after)->orderBy('id')->limit(50)->get()
            ->map(fn (LiveChatMessage $message) => [
                'id' => $message->id,
                'sender' => $message->sender,
                'body' => $message->body,
                'time' => jdate($message->created_at, 'HH:mm'),
            ])->all();
    }
}
