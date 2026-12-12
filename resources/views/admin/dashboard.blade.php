@extends('layouts.admin')
@section('title', 'داشبورد')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="a-card stat"><div class="label">سفارش‌های امروز</div><div class="value">{{ fa_num($stats['today_orders']) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="a-card stat"><div class="label">فروش پرداخت‌شده‌ی ۳۰ روز اخیر</div><div class="value">{{ toman($stats['revenue_30']) }}</div></div></div>
    <div class="col-6 col-xl-3"><a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="a-card stat d-block text-reset text-decoration-none"><div class="label">منتظر آماده‌سازی</div><div class="value">{{ fa_num($stats['to_prepare']) }}</div></a></div>
    <div class="col-6 col-xl-3"><a href="{{ route('admin.users.index', ['wholesale' => 'pending']) }}" class="a-card stat d-block text-reset text-decoration-none"><div class="label">درخواست‌های همکاری</div><div class="value">{{ fa_num($stats['wholesale_requests']) }}</div></a></div>
</div>

@if($pendingReviews || $failedSms)
<div class="d-flex flex-wrap gap-2 mb-4">
    @if($pendingReviews)<a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}" class="btn btn-light"><i class="bi bi-chat-heart"></i> {{ fa_num($pendingReviews) }} نظر منتظر تأیید</a>@endif
    @if($failedSms)<a href="{{ route('admin.sms-logs.index', ['status' => 'failed']) }}" class="btn btn-light text-danger"><i class="bi bi-exclamation-triangle"></i> {{ fa_num($failedSms) }} پیامک ناموفق در ۲۴ ساعت اخیر</a>@endif
</div>
@endif

<div class="row g-4">
    <div class="col-xl-8">
        <div class="a-card">
            <div class="a-card-head">آخرین سفارش‌ها <a href="{{ route('admin.orders.index') }}" class="small fw-normal">همه</a></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>شماره</th><th>گیرنده</th><th>نوع</th><th>مبلغ</th><th>وضعیت</th></tr></thead>
                    <tbody>
                    @forelse($latestOrders as $o)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $o) }}" dir="ltr">{{ $o->number }}</a></td>
                            <td>{{ $o->receiver_name }}</td>
                            <td>{{ $o->customer_type === 'wholesale' ? 'عمده' : 'خرده' }}</td>
                            <td>{{ toman($o->total) }}</td>
                            <td><span class="badge text-bg-{{ $o->statusColor() }}">{{ $o->statusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">هنوز سفارشی ثبت نشده.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="a-card">
            <div class="a-card-head">موجودی رو به اتمام <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="small fw-normal">همه</a></div>
            <ul class="list-group list-group-flush">
                @forelse($lowStock as $p)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.products.edit', $p) }}" class="text-truncate">{{ $p->name }}</a>
                        <span class="badge {{ $p->stock ? 'text-bg-warning' : 'text-bg-danger' }}">{{ fa_num($p->stock) }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-secondary">موجودی همه‌ی محصولات کافی است.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
