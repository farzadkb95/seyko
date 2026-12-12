@extends('layouts.admin')
@section('title', 'گزارش فروش')

@section('content')
<div class="a-card mb-4">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
        <div class="col-12 col-sm-4 col-lg-3">
            <label for="report-from" class="form-label">از تاریخ</label>
            <input id="report-from" type="date" name="from" class="form-control" value="{{ $from->format('Y-m-d') }}" required>
        </div>
        <div class="col-12 col-sm-4 col-lg-3">
            <label for="report-to" class="form-label">تا تاریخ</label>
            <input id="report-to" type="date" name="to" class="form-control" value="{{ $to->format('Y-m-d') }}" required>
        </div>
        <div class="col-12 col-sm-auto d-flex gap-2">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> اعمال بازه</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.reports.export', ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]) }}"><i class="bi bi-download"></i> خروجی CSV</a>
        </div>
    </form>
    <p class="small text-secondary mt-2 mb-0">گزارش بر اساس زمان پرداخت سفارش محاسبه می‌شود؛ حداکثر بازه‌ی قابل انتخاب یک سال است.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="a-card stat"><div class="label">سفارش‌های پرداخت‌شده</div><div class="value">{{ fa_num($summary['orders']) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="a-card stat"><div class="label">درآمد پرداخت‌شده</div><div class="value">{{ toman($summary['revenue']) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="a-card stat"><div class="label">میانگین مبلغ سفارش</div><div class="value">{{ toman($summary['average']) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="a-card stat"><div class="label">عمده / خرده</div><div class="value fs-4">{{ fa_num($summary['wholesale_orders']) }} / {{ fa_num($summary['retail_orders']) }}</div></div></div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <section class="a-card" aria-labelledby="daily-sales-title">
            <div class="a-card-head" id="daily-sales-title">فروش روزانه</div>
            @php($maxRevenue = max((int) $days->max('revenue'), 1))
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th scope="col">روز</th><th scope="col">سفارش</th><th scope="col">درآمد</th><th scope="col">نمودار</th></tr></thead>
                    <tbody>
                    @foreach($days->reverse() as $row)
                        <tr>
                            <th scope="row" class="text-nowrap">{{ jdate($row->day, 'yyyy/MM/dd') }}</th>
                            <td>{{ fa_num($row->orders) }}</td>
                            <td class="text-nowrap">{{ toman($row->revenue) }}</td>
                            <td style="min-width:120px"><div class="progress" role="img" aria-label="{{ fa_num((int) round($row->revenue * 100 / $maxRevenue)) }} درصد از بیشترین درآمد این بازه"><div class="progress-bar bg-primary" style="width: {{ min(100, (int) round($row->revenue * 100 / $maxRevenue)) }}%"></div></div></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="col-xl-4">
        <section class="a-card" aria-labelledby="best-sellers-title">
            <div class="a-card-head" id="best-sellers-title">پرفروش‌ترین محصولات</div>
            <ol class="list-group list-group-numbered list-group-flush">
                @forelse($bestSellers as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-start gap-3 px-0">
                        <div class="me-auto"><div class="fw-semibold">{{ $product->product_name }}</div><small class="text-secondary">{{ toman((int) $product->revenue) }}</small></div>
                        <span class="badge text-bg-primary rounded-pill">{{ fa_num((int) $product->units) }} عدد</span>
                    </li>
                @empty
                    <li class="list-group-item text-secondary px-0">در این بازه سفارشی پرداخت نشده است.</li>
                @endforelse
            </ol>
        </section>
    </div>
</div>
@endsection
