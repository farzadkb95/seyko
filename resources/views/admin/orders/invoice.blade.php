<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>فاکتور {{ $order->number }}</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    <style>
        body { font-family: Vazirmatn, Tahoma, sans-serif; color: #2a2342; max-width: 820px; margin: 2rem auto; padding: 0 1rem; font-size: 14px; }
        header { display: flex; justify-content: space-between; align-items: start; border-bottom: 2px solid #2a2342; padding-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        th, td { border: 1px solid #ccc; padding: .5rem; text-align: right; }
        th { background: #f4f1f8; }
        .totals td { font-weight: bold; }
        .box { border: 1px solid #ccc; padding: .75rem 1rem; margin-top: 1rem; }
        .print { margin-top: 1.5rem; padding: .5rem 1.5rem; }
        @media print { .print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
<header>
    <div><h1 style="margin:0">{{ setting('site_name', 'سیکو') }}</h1><div>{{ setting('address') }}</div><div dir="ltr">{{ setting('phone') }}</div></div>
    <div><div><b>فاکتور فروش</b></div><div>شماره: <span dir="ltr">{{ $order->number }}</span></div><div>تاریخ: {{ jdate($order->created_at) }}</div></div>
</header>
<div class="box">
    <b>خریدار:</b> {{ $order->user?->company_name ?: $order->receiver_name }}
    @if($order->user?->national_id) — شناسه ملی/کد اقتصادی: {{ $order->user->national_id }}@endif<br>
    <b>نشانی:</b> {{ $order->province }}، {{ $order->city }}، {{ $order->address }} — کد پستی {{ $order->postal_code }} — تلفن <span dir="ltr">{{ $order->receiver_mobile }}</span>
</div>
<table>
    <thead><tr><th>#</th><th>شرح کالا</th><th>تعداد</th><th>قیمت واحد (تومان)</th><th>جمع (تومان)</th></tr></thead>
    <tbody>
    @foreach($order->items as $item)
        <tr><td>{{ fa_num($loop->iteration) }}</td><td>{{ $item->displayName() }}</td><td>{{ fa_num($item->quantity) }}</td><td>{{ fa_num(number_format($item->unit_price)) }}</td><td>{{ fa_num(number_format($item->total)) }}</td></tr>
    @endforeach
    </tbody>
    <tfoot class="totals">
        <tr><td colspan="4">جمع کالاها</td><td>{{ fa_num(number_format($order->subtotal)) }}</td></tr>
        @if($order->discount)<tr><td colspan="4">تخفیف</td><td>{{ fa_num(number_format($order->discount)) }}</td></tr>@endif
        @if($order->points_discount)<tr><td colspan="4">تخفیف امتیاز باشگاه</td><td>{{ fa_num(number_format($order->points_discount)) }}</td></tr>@endif
        <tr><td colspan="4">هزینه‌ی ارسال</td><td>{{ fa_num(number_format($order->shipping)) }}</td></tr>
        <tr><td colspan="4">مبلغ قابل پرداخت</td><td>{{ fa_num(number_format($order->total)) }}</td></tr>
    </tfoot>
</table>
<p>وضعیت پرداخت: {{ \App\Models\Order::PAYMENT_STATUSES[$order->payment_status] }} @if($order->ref_id)— کد پیگیری {{ $order->ref_id }}@endif</p>
<button class="print" onclick="window.print()">چاپ فاکتور</button>
</body>
</html>
