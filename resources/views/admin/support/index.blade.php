@extends('layouts.admin')
@section('title', 'تیکت‌های پشتیبانی')

@section('content')
<div class="a-card mb-3">
    <form class="row g-2" method="GET" action="{{ route('admin.support.index') }}">
        <div class="col-12 col-md-6"><label class="visually-hidden" for="ticket-q">جستجو</label><input id="ticket-q" class="form-control" name="q" value="{{ request('q') }}" placeholder="شماره، موضوع یا موبایل مشتری"></div>
        <div class="col-8 col-md-4"><label class="visually-hidden" for="ticket-status">وضعیت</label><select id="ticket-status" name="status" class="form-select"><option value="">همه‌ی وضعیت‌ها</option>@foreach(\App\Models\SupportTicket::STATUSES as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-4 col-md-2 d-grid"><button class="btn btn-primary">فیلتر</button></div>
    </form>
</div>
<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>شماره</th><th>موضوع</th><th>مشتری</th><th>سفارش</th><th>وضعیت</th><th>آخرین پاسخ</th><th></th></tr></thead>
            <tbody>
            @forelse($tickets as $ticket)
                <tr>
                    <td dir="ltr" class="text-end text-nowrap">{{ $ticket->number }}</td>
                    <td>{{ $ticket->subject }}</td>
                    <td>{{ $ticket->user->name }}<small class="d-block text-secondary" dir="ltr">{{ $ticket->user->mobile }}</small></td>
                    <td dir="ltr">{{ $ticket->order?->number ?? '—' }}</td>
                    <td><span class="badge text-bg-{{ $ticket->status === 'closed' ? 'secondary' : ($ticket->status === 'waiting_customer' ? 'warning' : 'primary') }}">{{ \App\Models\SupportTicket::STATUSES[$ticket->status] }}</span></td>
                    <td class="text-nowrap">{{ jdate($ticket->last_reply_at ?? $ticket->created_at, 'yyyy/MM/dd HH:mm') }}</td>
                    <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.support.show', $ticket) }}">بررسی</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">تیکتی با این فیلتر پیدا نشد.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $tickets->links() }}</div>
</div>
@endsection
