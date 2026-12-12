@extends('layouts.admin')
@section('title', 'سفارش '.$order->number)

@section('content')
<div class="row g-4">
    <div class="col-xl-8 d-flex flex-column gap-4">
        <div class="a-card">
            <div class="a-card-head">
                اقلام سفارش
                <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn btn-sm btn-light"><i class="bi bi-printer"></i> فاکتور</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>محصول</th><th>قیمت واحد</th><th>تعداد</th><th>جمع</th></tr></thead>
                    <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>@if($item->product)<a href="{{ route('admin.products.edit', $item->product) }}">{{ $item->displayName() }}</a>@else{{ $item->displayName() }}@endif</td>
                            <td>{{ toman($item->unit_price) }}</td>
                            <td>{{ fa_num($item->quantity) }}</td>
                            <td>{{ toman($item->total) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3">جمع کالاها</td><td>{{ toman($order->subtotal) }}</td></tr>
                        @if($order->discount)<tr><td colspan="3">تخفیف ({{ $order->coupon_code }})</td><td>−{{ toman($order->discount) }}</td></tr>@endif
                        @if($order->points_discount)<tr><td colspan="3">امتیاز باشگاه ({{ fa_num($order->points_used) }} امتیاز)</td><td>−{{ toman($order->points_discount) }}</td></tr>@endif
                        <tr><td colspan="3">ارسال</td><td>{{ toman($order->shipping) }}</td></tr>
                        <tr class="fw-bold"><td colspan="3">مبلغ کل</td><td>{{ toman($order->total) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="a-card p-3">
            <h2 class="h6 fw-bold">گیرنده و ارسال</h2>
            <p class="mb-1">{{ $order->receiver_name }} — <span dir="ltr">{{ $order->receiver_mobile }}</span></p>
            <p class="mb-1">{{ $order->province }}، {{ $order->city }}، {{ $order->address }}</p>
            @if($order->delivery_method_name)<p class="mb-1"><b>روش ارسال:</b> {{ $order->delivery_method_name }}</p>@endif
            <p class="mb-0">کد پستی: <span dir="ltr">{{ $order->postal_code }}</span></p>
            @if($order->note)<div class="alert alert-light mt-3 mb-0"><b>یادداشت مشتری:</b> {{ $order->note }}</div>@endif
        </div>
    </div>

    <div class="col-xl-4 d-flex flex-column gap-4">
        <div class="a-card p-3">
            <h2 class="h6 fw-bold">به‌روزرسانی سفارش</h2>
            <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                @csrf @method('PUT')
                <label for="status" class="form-label">وضعیت</label>
                <select id="status" name="status" class="form-select mb-3">
                    @foreach(\App\Models\Order::STATUSES as $k => $l)<option value="{{ $k }}" @selected($order->status === $k)>{{ $l }}</option>@endforeach
                </select>
                <label for="payment_status" class="form-label">وضعیت پرداخت</label>
                <select id="payment_status" name="payment_status" class="form-select mb-3">
                    @foreach(\App\Models\Order::PAYMENT_STATUSES as $k => $l)<option value="{{ $k }}" @selected($order->payment_status === $k)>{{ $l }}</option>@endforeach
                </select>
                <label for="tracking_code" class="form-label">کد رهگیری پست</label>
                <input id="tracking_code" name="tracking_code" class="form-control mb-3" dir="ltr" value="{{ old('tracking_code', $order->tracking_code) }}">
                <button class="btn btn-brand w-100">ذخیره</button>
                <p class="form-text mb-0">لغو سفارش، موجودی کالاها را به انبار برمی‌گرداند.</p>
            </form>
        </div>

        <div class="a-card p-3 small">
            <p class="mb-1"><b>ثبت:</b> {{ jdate($order->created_at, 'yyyy/MM/dd HH:mm') }}</p>
            <p class="mb-1"><b>نوع مشتری:</b> {{ $order->customer_type === 'wholesale' ? 'همکار (عمده)' : 'خرده‌فروشی' }}</p>
            <p class="mb-1"><b>روش پرداخت:</b> {{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method] }}@if($order->gateway) — {{ $order->gatewayLabel() }}@endif</p>
            @if($order->paid_at)<p class="mb-1"><b>زمان پرداخت:</b> {{ jdate($order->paid_at, 'yyyy/MM/dd HH:mm') }}</p>@endif
            @if($order->ref_id)<p class="mb-1"><b>کد پیگیری بانک:</b> <span dir="ltr">{{ $order->ref_id }}</span></p>@endif
            @if($order->user)
                <p class="mb-0"><b>حساب:</b> {{ $order->user->name }} @if($order->user->company_name)({{ $order->user->company_name }})@endif</p>
            @endif
        </div>
    </div>
</div>
@endsection
