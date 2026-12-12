@extends('layouts.front')
@section('title', 'پشتیبانی | '.setting('site_name', 'سیکو'))

@section('content')
<div class="container py-4" style="max-width: 1000px">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><a href="{{ route('account.index') }}" class="small">بازگشت به حساب من</a><h1 class="h2 mt-2 mb-0">پشتیبانی</h1></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="sk-card p-3 p-lg-4" aria-labelledby="tickets-title">
                <h2 class="h4 mb-3" id="tickets-title">درخواست‌های من</h2>
                @forelse($tickets as $ticket)
                    <a class="d-flex justify-content-between align-items-start gap-3 border-bottom py-3 text-decoration-none text-reset" href="{{ route('account.support.show', $ticket->number) }}">
                        <span class="min-w-0"><b class="d-block text-truncate">{{ $ticket->subject }}</b><small class="text-muted-sk" dir="ltr">{{ $ticket->number }}@if($ticket->order) · {{ $ticket->order->number }}@endif</small></span>
                        <span class="badge text-bg-{{ $ticket->status === 'closed' ? 'secondary' : ($ticket->status === 'waiting_customer' ? 'warning' : 'primary') }}">{{ \App\Models\SupportTicket::STATUSES[$ticket->status] }}</span>
                    </a>
                @empty
                    <p class="text-muted-sk mb-0">هنوز درخواستی ثبت نکرده‌ای.</p>
                @endforelse
                <div class="mt-3">{{ $tickets->links() }}</div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="sk-card p-3 p-lg-4" aria-labelledby="new-ticket-title">
                <h2 class="h4 mb-3" id="new-ticket-title">ثبت درخواست جدید</h2>
                <form method="POST" action="{{ route('account.support.store') }}">
                    @csrf
                    <label class="form-label" for="ticket-subject">موضوع</label>
                    <input id="ticket-subject" name="subject" class="form-control mb-2" maxlength="160" required value="{{ old('subject') }}">
                    @error('subject')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                    <label class="form-label" for="ticket-order">سفارش مرتبط (اختیاری)</label>
                    <select id="ticket-order" name="order_number" class="form-select mb-2">
                        <option value="">بدون سفارش</option>
                        @foreach($orders as $order)<option value="{{ $order->number }}" @selected(old('order_number') === $order->number)>{{ $order->number }}</option>@endforeach
                    </select>
                    @error('order_number')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                    <label class="form-label" for="ticket-message">توضیحات</label>
                    <textarea id="ticket-message" name="message" class="form-control mb-2" rows="6" maxlength="5000" required>{{ old('message') }}</textarea>
                    @error('message')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <button class="btn btn-sk w-100">ثبت درخواست</button>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection
