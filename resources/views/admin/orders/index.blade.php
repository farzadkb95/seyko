@extends('layouts.admin')
@section('title', 'سفارش‌ها')

@section('content')
<ul class="nav nav-pills gap-1 mb-3 flex-nowrap overflow-auto">
    <li class="nav-item"><a class="nav-link @unless(request('status')) active @endunless" href="{{ route('admin.orders.index') }}">همه</a></li>
    @foreach(\App\Models\Order::STATUSES as $key => $label)
        <li class="nav-item"><a class="nav-link text-nowrap @if(request('status') === $key) active @endif" href="{{ route('admin.orders.index', ['status' => $key]) }}">{{ $label }} ({{ fa_num($counts[$key] ?? 0) }})</a></li>
    @endforeach
</ul>

<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <input name="q" value="{{ request('q') }}" class="form-control" style="max-width: 260px" placeholder="شماره سفارش، نام یا موبایل" aria-label="جستجو">
    <select name="type" class="form-select" style="max-width: 160px" aria-label="نوع مشتری">
        <option value="">همه‌ی مشتریان</option>
        <option value="retail" @selected(request('type') === 'retail')>خرده‌فروشی</option>
        <option value="wholesale" @selected(request('type') === 'wholesale')>عمده (همکار)</option>
    </select>
    <button class="btn btn-light">جستجو</button>
</form>

<div class="a-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>شماره</th><th>تاریخ</th><th>گیرنده</th><th>نوع</th><th>مبلغ</th><th>پرداخت</th><th>وضعیت</th></tr></thead>
            <tbody>
            @forelse($orders as $o)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $o) }}" dir="ltr" class="fw-bold">{{ $o->number }}</a></td>
                    <td class="text-nowrap">{{ jdate($o->created_at, 'yyyy/MM/dd HH:mm') }}</td>
                    <td>{{ $o->receiver_name }}<div class="small text-secondary" dir="ltr">{{ $o->receiver_mobile }}</div></td>
                    <td>{{ $o->customer_type === 'wholesale' ? 'عمده' : 'خرده' }}</td>
                    <td class="text-nowrap">{{ toman($o->total) }}</td>
                    <td><span class="badge {{ $o->isPaid() ? 'text-bg-success' : 'text-bg-light' }}">{{ \App\Models\Order::PAYMENT_STATUSES[$o->payment_status] }}</span></td>
                    <td><span class="badge text-bg-{{ $o->statusColor() }}">{{ $o->statusLabel() }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-5">سفارشی با این فیلتر وجود ندارد.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
