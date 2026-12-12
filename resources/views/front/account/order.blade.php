@extends('layouts.front')
@section('title', 'سفارش '.$order->number)

@section('content')
<div class="container py-4" style="max-width: 860px">
    <a href="{{ route('account.index') }}" class="small">بازگشت به حساب من</a>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-3">
        <h1 class="mb-0">سفارش <span dir="ltr">{{ $order->number }}</span></h1>
        <span class="badge fs-6 text-bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span>
    </div>

    {{-- Status timeline --}}
    @if($order->status !== 'cancelled')
        @php($steps = ['pending' => 'ثبت سفارش', 'processing' => 'آماده‌سازی', 'shipped' => 'ارسال', 'delivered' => 'تحویل'])
        @php($current = array_search($order->status, array_keys($steps)))
        <ol class="sk-timeline mb-4">
            @foreach($steps as $key => $label)
                <li class="@if($loop->index < $current) done @elseif($loop->index === $current) current @endif" @if($loop->index === $current) aria-current="step" @endif>
                    <span class="dot" aria-hidden="true"></span>{{ $label }}
                </li>
            @endforeach
        </ol>
    @endif

    @if($order->canPayOnline())
        <div class="sk-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>این سفارش هنوز پرداخت نشده است.</span>
            <form method="POST" action="{{ route('payment.pay', $order) }}" class="d-flex flex-wrap gap-2 align-items-center">
                @csrf
                @php($enabledGateways = app(\App\Services\PaymentManager::class)->enabled())
                @if(count($enabledGateways) > 1)
                    <label for="retry-gw" class="visually-hidden">درگاه</label>
                    <select id="retry-gw" name="gateway" class="form-select form-select-sm w-auto">
                        @foreach($enabledGateways as $key => $gw)<option value="{{ $key }}" @selected($order->gateway === $key)>{{ $gw->label() }}</option>@endforeach
                    </select>
                @endif
                <button class="btn btn-sk">پرداخت {{ toman($order->total) }}</button>
            </form>
        </div>
    @endif

    @if($order->payment_method === 'transfer' && ! $order->isPaid() && $order->status !== 'cancelled')
        <div class="sk-card p-3 mb-3">
            <h2 class="h5">اطلاعات واریز</h2>
            <p class="mb-1">مبلغ {{ toman($order->total) }} را به حساب زیر واریز کنید و رسید را برای ما بفرستید:</p>
            <ul class="mb-0">
                @if(setting('bank_owner'))<li>به نام: {{ setting('bank_owner') }}</li>@endif
                @if(setting('bank_card'))<li>شماره کارت: <span dir="ltr">{{ setting('bank_card') }}</span></li>@endif
                @if(setting('bank_sheba'))<li>شبا: <span dir="ltr">{{ setting('bank_sheba') }}</span></li>@endif
            </ul>
        </div>
    @endif

    <div class="sk-card p-3 p-lg-4">
        @foreach($order->items as $item)
            <div class="sum-row"><span>{{ $item->displayName() }} × {{ fa_num($item->quantity) }}</span><span>{{ toman($item->total) }}</span></div>
        @endforeach
        <hr>
        @if($order->discount)<div class="sum-row text-success"><span>تخفیف</span><span>−{{ toman($order->discount) }}</span></div>@endif
        @if($order->points_discount)<div class="sum-row text-success"><span>تخفیف امتیاز ({{ fa_num($order->points_used) }} امتیاز)</span><span>−{{ toman($order->points_discount) }}</span></div>@endif
        <div class="sum-row"><span>ارسال</span><span>{{ $order->shipping ? toman($order->shipping) : 'رایگان' }}</span></div>
        @if($order->delivery_method_name)<div class="sum-row small text-secondary"><span>روش ارسال</span><span>{{ $order->delivery_method_name }}</span></div>@endif
        <div class="sum-row fw-bold fs-5"><span>جمع کل</span><span>{{ toman($order->total) }}</span></div>
        <hr>
        <p class="mb-1"><b>تاریخ ثبت:</b> {{ jdate($order->created_at, 'yyyy/MM/dd HH:mm') }}</p>
        <p class="mb-1"><b>روش پرداخت:</b> {{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method] }}@if($order->gateway) ({{ $order->gatewayLabel() }})@endif — {{ \App\Models\Order::PAYMENT_STATUSES[$order->payment_status] }}</p>
        @if($order->ref_id)<p class="mb-1"><b>کد پیگیری بانک:</b> <span dir="ltr">{{ $order->ref_id }}</span></p>@endif
        @if($order->points_earned)<p class="mb-1 club-hint"><i class="bi bi-gem"></i> {{ fa_num($order->points_earned) }} امتیاز باشگاه از این خرید گرفتی</p>@endif
        @if($order->tracking_code)<p class="mb-1"><b>کد رهگیری پست:</b> <span dir="ltr">{{ $order->tracking_code }}</span></p>@endif
        @if($order->delivery_method_name)<p class="mb-1"><b>روش ارسال:</b> {{ $order->delivery_method_name }}</p>@endif
        <p class="mb-0"><b>ارسال به:</b> {{ $order->receiver_name }}، {{ $order->province }}، {{ $order->city }}، {{ $order->address }}</p>
    </div>
</div>
@endsection
