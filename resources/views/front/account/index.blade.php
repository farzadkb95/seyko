@extends('layouts.front')
@section('title', 'حساب من | '.setting('site_name', 'سیکو'))

@section('content')
<div class="container py-4">
    <h1 class="mb-1">سلام {{ $user->name }}</h1>
    <p class="text-muted-sk">نوع حساب: {{ \App\Models\User::WHOLESALE_LABELS[$user->wholesale_status] }}</p>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sk-card p-3 p-lg-4">
                <h2 class="h4 mb-3">سفارش‌های من</h2>
                @if($orders->isEmpty())
                    <div class="empty-state py-4"><div class="emoji">📦</div><p>هنوز سفارشی ثبت نکرده‌ای.</p><a href="{{ route('shop.index') }}" class="btn btn-sk">شروع خرید</a></div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>شماره</th><th>تاریخ</th><th>مبلغ</th><th>وضعیت</th><th></th></tr></thead>
                            <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td dir="ltr" class="text-end">{{ $order->number }}</td>
                                    <td>{{ jdate($order->created_at) }}</td>
                                    <td>{{ toman($order->total) }}</td>
                                    <td><span class="badge text-bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span></td>
                                    <td><a href="{{ route('account.orders.show', $order->number) }}" class="btn btn-sm btn-sk-outline">جزئیات</a></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $orders->links() }}</div>
                @endif
            </div>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-4">
            <a href="{{ route('account.support.index') }}" class="sk-card p-3 d-flex align-items-center gap-3 text-decoration-none">
                <i class="bi bi-life-preserver fs-3" style="color: var(--sk-pink)"></i>
                <span><b class="d-block">پشتیبانی سفارش‌ها</b><small class="text-muted-sk">ثبت درخواست و پیگیری پاسخ‌ها</small></span>
            </a>
            @if(setting('club_enabled') === '1')
                <a href="{{ route('account.club') }}" class="sk-card club-card p-3 d-flex align-items-center gap-3 text-decoration-none">
                    <i class="bi bi-gem fs-2"></i>
                    <span><b class="d-block">باشگاه مشتریان سیکو</b><small>{{ fa_num(number_format($user->points)) }} امتیاز — ارزش {{ toman($user->points * max(1, (int) setting('point_value', 100))) }}</small></span>
                </a>
            @endif
            <a href="{{ route('wishlist.index') }}" class="sk-card p-3 d-flex align-items-center gap-3 text-decoration-none">
                <i class="bi bi-heart-fill fs-3" style="color: var(--sk-pink)"></i>
                <span><b class="d-block">علاقه‌مندی‌های من</b><small class="text-muted-sk">{{ fa_num(count($wishlistIds ?? [])) }} محصول</small></span>
            </a>
            <div class="sk-card p-3 p-lg-4" id="wholesale">
                <h2 class="h5">همکاری و خرید عمده</h2>
                @if($user->wholesale_status === 'approved')
                    <p class="mb-0 text-success fw-bold">حساب همکاری شما فعال است؛ قیمت‌های عمده را در فروشگاه می‌بینید.</p>
                @elseif($user->wholesale_status === 'pending')
                    <p class="mb-0">درخواست شما در حال بررسی است.</p>
                @else
                    @if($user->wholesale_status === 'rejected')<p class="small text-danger">درخواست قبلی تأیید نشد. می‌توانید با اطلاعات کامل‌تر دوباره درخواست دهید.</p>@endif
                    <form method="POST" action="{{ route('account.wholesale') }}">
                        @csrf
                        <label for="company_name" class="form-label">نام فروشگاه یا شرکت</label>
                        <input id="company_name" name="company_name" class="form-control mb-2" required value="{{ old('company_name', $user->company_name) }}">
                        <label for="national_id" class="form-label">شناسه ملی / کد اقتصادی (اختیاری)</label>
                        <input id="national_id" name="national_id" class="form-control mb-3" dir="ltr" value="{{ old('national_id', $user->national_id) }}">
                        <button class="btn btn-sk w-100">ارسال درخواست همکاری</button>
                    </form>
                @endif
            </div>

            <div class="sk-card p-3 p-lg-4">
                <h2 class="h5">اطلاعات حساب</h2>
                <form method="POST" action="{{ route('account.profile') }}">
                    @csrf @method('PUT')
                    <label for="p-name" class="form-label">نام</label>
                    <input id="p-name" name="name" class="form-control mb-2" required value="{{ old('name', $user->name) }}">
                    <label for="p-email" class="form-label">ایمیل (اختیاری)</label>
                    <input id="p-email" type="email" name="email" class="form-control mb-2" dir="ltr" value="{{ old('email', $user->email) }}">
                    <div class="row g-2">
                        <div class="col-6"><label for="p-prov" class="form-label">استان</label>
                            <select id="p-prov" name="province" class="form-select">
                                <option value="">—</option>
                                @foreach(config('iran.provinces') as $prov)<option @selected(old('province', $user->province) === $prov)>{{ $prov }}</option>@endforeach
                            </select></div>
                        <div class="col-6"><label for="p-city" class="form-label">شهر</label><input id="p-city" name="city" class="form-control" value="{{ old('city', $user->city) }}"></div>
                    </div>
                    <label for="p-addr" class="form-label mt-2">نشانی</label>
                    <textarea id="p-addr" name="address" rows="2" class="form-control mb-2">{{ old('address', $user->address) }}</textarea>
                    <label for="p-post" class="form-label">کد پستی</label>
                    <input id="p-post" name="postal_code" class="form-control mb-2" dir="ltr" inputmode="numeric" value="{{ old('postal_code', $user->postal_code) }}">
                    <label for="p-pass" class="form-label">رمز عبور جدید (اختیاری)</label>
                    <input id="p-pass" type="password" name="password" class="form-control mb-2" autocomplete="new-password">
                    <label for="p-pass2" class="form-label">تکرار رمز جدید</label>
                    <input id="p-pass2" type="password" name="password_confirmation" class="form-control mb-3" autocomplete="new-password">
                    <div class="form-check mb-3">
                        <input id="cart-reminders" type="checkbox" name="cart_reminders" value="1" class="form-check-input" @checked(old('cart_reminders', $user->cart_reminders))>
                        <label for="cart-reminders" class="form-check-label small">با پیامک یادآوری سبد خرید موافقم.</label>
                    </div>
                    <button class="btn btn-sk-outline w-100">ذخیره‌ی اطلاعات</button>
                </form>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf<button class="btn btn-link text-danger p-0">خروج از حساب</button></form>
            </div>
        </div>
    </div>
</div>
@endsection
