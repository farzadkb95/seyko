@extends('layouts.admin')
@section('title', 'جزئیات سفارش خرید')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div><a href="{{ route('admin.purchases.index') }}" class="small">بازگشت به سفارش‌های تأمین</a><h2 class="h4 mt-2 mb-1">سفارش <span dir="ltr">{{ $purchaseOrder->number }}</span></h2><p class="text-secondary mb-0">{{ $purchaseOrder->supplier->name }} · {{ jdate($purchaseOrder->ordered_at, 'yyyy/MM/dd') }}</p></div>
    <span class="badge fs-6 text-bg-{{ $purchaseOrder->status === 'received' ? 'success' : ($purchaseOrder->status === 'partially_received' ? 'warning' : 'secondary') }}">{{ \App\Models\PurchaseOrder::STATUSES[$purchaseOrder->status] }}</span>
</div>
@if(! in_array($purchaseOrder->status, ['received', 'cancelled'], true))
    <form method="POST" action="{{ route('admin.purchases.cancel', $purchaseOrder) }}" data-confirm="سفارش تأمین لغو شود؟ کالاهایی که قبلاً ثبت شده‌اند در موجودی باقی می‌مانند." class="mb-3">@csrf<button class="btn btn-sm btn-outline-danger">لغو سفارش تأمین</button></form>
@endif
@if($purchaseOrder->note)<div class="alert alert-light">یادداشت: {{ $purchaseOrder->note }}</div>@endif

<section class="a-card p-0 overflow-hidden mb-4" aria-label="اقلام سفارش خرید">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>محصول</th><th>تنوع</th><th>تعداد سفارش</th><th>دریافت‌شده</th><th>باقی‌مانده</th><th>بهای واحد</th><th>ارزش خط</th></tr></thead>
            <tbody>
            @foreach($purchaseOrder->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->variant?->name ?? '—' }}</td>
                    <td>{{ fa_num($item->quantity) }}</td>
                    <td>{{ fa_num($item->received_quantity) }}</td>
                    <td>{{ fa_num(max(0, $item->quantity - $item->received_quantity)) }}</td>
                    <td class="text-nowrap">{{ toman($item->unit_cost) }}</td>
                    <td class="text-nowrap">{{ toman($item->unit_cost * $item->quantity) }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot><tr class="fw-bold"><td colspan="6">ارزش تقریبی کل</td><td class="text-nowrap">{{ toman($purchaseOrder->orderedValue()) }}</td></tr></tfoot>
        </table>
    </div>
</section>

@if(! in_array($purchaseOrder->status, ['received', 'cancelled'], true))
    <section class="a-card" aria-labelledby="receive-purchase-title">
        <h3 class="h5" id="receive-purchase-title">ثبت کالای رسیده</h3>
        <p class="small text-secondary">مقدار این فرم، تعداد جدیدی است که امروز تحویل گرفته‌اید. موجودی محصول یا تنوع پس از ذخیره افزایش می‌یابد.</p>
        <form method="POST" action="{{ route('admin.purchases.receive', $purchaseOrder) }}">
            @csrf
            <div class="row g-3">
                @foreach($purchaseOrder->items as $item)
                    @php($remaining = max(0, $item->quantity - $item->received_quantity))
                    <div class="col-12 col-md-6 col-xl-4">
                        <label for="receive-{{ $item->id }}" class="form-label">{{ $item->product->name }}{{ $item->variant ? ' — '.$item->variant->name : '' }} <small class="text-secondary">(باقی‌مانده: {{ fa_num($remaining) }})</small></label>
                        <input id="receive-{{ $item->id }}" type="number" name="received[{{ $item->id }}]" class="form-control" min="0" max="{{ $remaining }}" value="0" @disabled($remaining === 0)>
                    </div>
                @endforeach
            </div>
            @error('received')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            <button class="btn btn-primary mt-3">ثبت دریافت و افزایش موجودی</button>
        </form>
    </section>
@endif
@endsection
