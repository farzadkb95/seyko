@extends('layouts.admin')
@section('title', 'سفارش‌های تأمین کالا')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-secondary mb-0">ثبت سفارش به تأمین‌کننده و افزایش موجودی هنگام دریافت واقعی کالا.</p>
    <a class="btn btn-primary" href="{{ route('admin.purchases.create') }}"><i class="bi bi-plus-lg"></i> سفارش خرید جدید</a>
</div>
<div class="a-card mb-3">
    <form method="GET" action="{{ route('admin.purchases.index') }}" class="row g-2 align-items-end">
        <div class="col-8 col-md-4"><label for="purchase-status" class="form-label">وضعیت</label><select id="purchase-status" name="status" class="form-select"><option value="">همه</option>@foreach(\App\Models\PurchaseOrder::STATUSES as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-4 col-md-2 d-grid"><button class="btn btn-outline-primary">فیلتر</button></div>
    </form>
</div>
<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>شماره</th><th>تأمین‌کننده</th><th>تاریخ</th><th>اقلام</th><th>ارزش تقریبی</th><th>وضعیت</th><th></th></tr></thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td dir="ltr" class="text-end text-nowrap">{{ $order->number }}</td>
                    <td>{{ $order->supplier->name }}</td>
                    <td>{{ jdate($order->ordered_at, 'yyyy/MM/dd') }}</td>
                    <td>{{ fa_num($order->items_count) }}</td>
                    <td class="text-nowrap">{{ toman($order->orderedValue()) }}</td>
                    <td><span class="badge text-bg-{{ $order->status === 'received' ? 'success' : ($order->status === 'partially_received' ? 'warning' : 'secondary') }}">{{ \App\Models\PurchaseOrder::STATUSES[$order->status] }}</span></td>
                    <td><a href="{{ route('admin.purchases.show', $order) }}" class="btn btn-sm btn-outline-primary">جزئیات</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">سفارش تأمین کالایی ثبت نشده است.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $orders->links() }}</div>
</div>
@endsection
