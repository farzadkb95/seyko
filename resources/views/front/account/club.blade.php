@extends('layouts.front')
@section('title', 'باشگاه مشتریان | '.setting('site_name', 'سیکو'))

@section('content')
<div class="container py-4" style="max-width: 860px">
    <a href="{{ route('account.index') }}" class="small">بازگشت به حساب من</a>
    <h1 class="my-3">باشگاه مشتریان سیکو</h1>

    <div class="club-hero mb-4">
        <div>
            <div class="small">امتیاز فعلی تو</div>
            <div class="club-points">{{ fa_num(number_format($user->points)) }}</div>
            <div>ارزش: {{ toman($user->points * $loyalty->pointValue()) }} تخفیف</div>
        </div>
        <i class="bi bi-gem" aria-hidden="true"></i>
    </div>

    @if($loyalty->enabled())
        <div class="sk-card p-3 mb-4">
            <h2 class="h5">چطور کار می‌کند؟</h2>
            <ul class="mb-0">
                <li>به ازای هر {{ toman($loyalty->earnPer()) }} خرید، ۱ امتیاز می‌گیری (بعد از پرداخت سفارش).</li>
                <li>هر امتیاز = {{ toman($loyalty->pointValue()) }} تخفیف در خرید بعدی.</li>
                <li>از {{ fa_num((int) setting('points_min_redeem', 100)) }} امتیاز به بالا، در صفحه‌ی پرداخت تیک «استفاده از امتیاز» را بزن (تا {{ fa_num((int) setting('points_max_percent', 50)) }}٪ مبلغ سبد).</li>
            </ul>
        </div>
    @endif

    <div class="sk-card p-3 p-lg-4">
        <h2 class="h5 mb-3">تاریخچه‌ی امتیاز</h2>
        @forelse($transactions as $t)
            <div class="sum-row border-bottom py-2">
                <span>
                    {{ \App\Models\PointTransaction::TYPES[$t->type] ?? $t->type }}
                    <small class="d-block text-muted-sk">{{ $t->description }} — {{ jdate($t->created_at) }}</small>
                </span>
                <b class="{{ $t->points > 0 ? 'text-success' : 'text-danger' }}" dir="ltr">{{ $t->points > 0 ? '+' : '' }}{{ fa_num($t->points) }}</b>
            </div>
        @empty
            <div class="empty-state py-3"><div class="emoji">💎</div><p class="mb-0">با اولین خرید، امتیازهایت اینجا جمع می‌شوند.</p></div>
        @endforelse
        <div class="mt-3">{{ $transactions->links() }}</div>
    </div>
</div>
@endsection
