@extends('layouts.admin')
@section('title', 'بررسی تیکت')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div><a href="{{ route('admin.support.index') }}" class="small">بازگشت به تیکت‌ها</a><h2 class="h4 mt-2 mb-1">{{ $ticket->subject }}</h2><span class="small text-secondary" dir="ltr">{{ $ticket->number }}</span></div>
    <div class="small text-secondary">{{ $ticket->user->name }} · <span dir="ltr">{{ $ticket->user->mobile }}</span>@if($ticket->order) · سفارش <a href="{{ route('admin.orders.show', $ticket->order) }}" dir="ltr">{{ $ticket->order->number }}</a>@endif</div>
</div>

<section class="a-card mb-4" aria-label="گفت‌وگو">
    <div class="d-grid gap-3">
        @foreach($ticket->messages as $message)
            <article class="p-3 rounded-3 {{ $message->is_admin ? 'bg-primary-subtle' : 'bg-light' }}">
                <div class="d-flex justify-content-between gap-2 mb-2">
                    <b>{{ $message->is_admin ? 'پشتیبانی · '.($message->user?->name ?? 'مدیر') : ($message->user?->name ?? 'مشتری') }}</b>
                    <time class="small text-secondary" datetime="{{ $message->created_at->toIso8601String() }}">{{ jdate($message->created_at, 'yyyy/MM/dd HH:mm') }}</time>
                </div>
                <p class="mb-0" style="white-space:pre-wrap">{{ $message->body }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="a-card" aria-labelledby="ticket-reply-title">
    <h3 class="h5" id="ticket-reply-title">پاسخ و وضعیت</h3>
    <form method="POST" action="{{ route('admin.support.update', $ticket) }}">
        @csrf @method('PUT')
        <label class="form-label" for="ticket-status-update">وضعیت درخواست</label>
        <select id="ticket-status-update" name="status" class="form-select mb-3" required>
            @foreach(\App\Models\SupportTicket::STATUSES as $key => $label)<option value="{{ $key }}" @selected(old('status', $ticket->status) === $key)>{{ $label }}</option>@endforeach
        </select>
        <label class="form-label" for="ticket-reply">متن پاسخ (اختیاری)</label>
        <textarea id="ticket-reply" name="message" rows="5" maxlength="5000" class="form-control mb-2">{{ old('message') }}</textarea>
        @error('message')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
        <button class="btn btn-primary">ذخیره‌ی تغییرات</button>
    </form>
</section>
@endsection
