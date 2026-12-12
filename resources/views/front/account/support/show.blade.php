@extends('layouts.front')
@section('title', $ticket->subject.' | پشتیبانی')

@section('content')
<div class="container py-4" style="max-width: 900px">
    <a href="{{ route('account.support.index') }}" class="small">بازگشت به پشتیبانی</a>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 my-3">
        <div><h1 class="h3 mb-1">{{ $ticket->subject }}</h1><span class="small text-muted-sk" dir="ltr">{{ $ticket->number }}</span></div>
        <span class="badge text-bg-{{ $ticket->status === 'closed' ? 'secondary' : ($ticket->status === 'waiting_customer' ? 'warning' : 'primary') }}">{{ \App\Models\SupportTicket::STATUSES[$ticket->status] }}</span>
    </div>
    @if($ticket->order)<p class="small">سفارش مرتبط: <a href="{{ route('account.orders.show', $ticket->order->number) }}" dir="ltr">{{ $ticket->order->number }}</a></p>@endif

    <section class="sk-card p-3 p-lg-4 mb-4" aria-label="گفت‌وگو">
        <div class="d-grid gap-3">
            @foreach($ticket->messages as $message)
                <article class="p-3 rounded-3 {{ $message->is_admin ? 'bg-light' : 'bg-primary-subtle' }}">
                    <div class="d-flex justify-content-between gap-2 mb-2">
                        <b>{{ $message->is_admin ? 'پشتیبانی سیکو' : 'شما' }}</b>
                        <time class="small text-secondary" datetime="{{ $message->created_at->toIso8601String() }}">{{ jdate($message->created_at, 'yyyy/MM/dd HH:mm') }}</time>
                    </div>
                    <p class="mb-0" style="white-space:pre-wrap">{{ $message->body }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="sk-card p-3 p-lg-4" aria-labelledby="reply-title">
        <h2 class="h5" id="reply-title">پاسخ شما</h2>
        <form method="POST" action="{{ route('account.support.reply', $ticket->number) }}">
            @csrf
            <label for="reply-message" class="visually-hidden">متن پاسخ</label>
            <textarea id="reply-message" name="message" rows="4" maxlength="5000" class="form-control mb-2" required></textarea>
            @error('message')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
            <button class="btn btn-sk">ارسال پاسخ</button>
        </form>
    </section>
</div>
@endsection
