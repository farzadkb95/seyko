@extends('layouts.admin')
@section('title', 'تنظیمات فروشگاه')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="row g-4">
    @csrf @method('PUT')
    <div class="col-xl-7">
        <div class="a-card p-3">
            <h2 class="h6 fw-bold">برند و صفحه‌ی اول</h2>
            <label for="site_name" class="form-label">نام فروشگاه</label>
            <input id="site_name" name="site_name" class="form-control mb-3" required value="{{ old('site_name', $s['site_name']) }}">
            <label for="tagline" class="form-label">تیتر صفحه‌ی اول</label>
            <input id="tagline" name="tagline" class="form-control mb-3" value="{{ old('tagline', $s['tagline']) }}">
            <label for="about" class="form-label">داستان سیکو (هر خط یک پاراگراف)</label>
            <textarea id="about" name="about" rows="6" class="form-control mb-3">{{ old('about', $s['about']) }}</textarea>
            <div class="row g-3">
                <div class="col-md-6"><label for="phone" class="form-label">تلفن</label><input id="phone" name="phone" class="form-control" dir="ltr" value="{{ old('phone', $s['phone']) }}"></div>
                <div class="col-md-6"><label for="email" class="form-label">ایمیل</label><input id="email" name="email" type="email" class="form-control" dir="ltr" value="{{ old('email', $s['email']) }}"></div>
                <div class="col-md-6"><label for="instagram" class="form-label">اینستاگرام</label><input id="instagram" name="instagram" class="form-control" dir="ltr" value="{{ old('instagram', $s['instagram']) }}" placeholder="@siko"></div>
                <div class="col-md-6"><label for="address" class="form-label">نشانی</label><input id="address" name="address" class="form-control" value="{{ old('address', $s['address']) }}"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-5 d-flex flex-column gap-4">
        <div class="a-card p-3">
            <h2 class="h6 fw-bold">ارسال و همکاران (تومان)</h2>
            <label for="shipping_cost" class="form-label">هزینه‌ی ارسال</label>
            <input id="shipping_cost" name="shipping_cost" class="form-control mb-3" inputmode="numeric" dir="ltr" value="{{ old('shipping_cost', $s['shipping_cost']) }}">
            <label for="free_shipping_over" class="form-label">ارسال رایگان برای سبدهای بالای</label>
            <input id="free_shipping_over" name="free_shipping_over" class="form-control mb-3" inputmode="numeric" dir="ltr" value="{{ old('free_shipping_over', $s['free_shipping_over']) }}" placeholder="۰ = غیرفعال">
            <label for="wholesale_min_order" class="form-label">حداقل مبلغ سفارش همکاران</label>
            <input id="wholesale_min_order" name="wholesale_min_order" class="form-control" inputmode="numeric" dir="ltr" value="{{ old('wholesale_min_order', $s['wholesale_min_order']) }}" placeholder="۰ = بدون حداقل">
        </div>
        <div class="a-card p-3">
            <h2 class="h6 fw-bold">حساب بانکی برای واریز همکاران</h2>
            <label for="bank_owner" class="form-label">به نام</label>
            <input id="bank_owner" name="bank_owner" class="form-control mb-3" value="{{ old('bank_owner', $s['bank_owner']) }}">
            <label for="bank_card" class="form-label">شماره کارت</label>
            <input id="bank_card" name="bank_card" class="form-control mb-3" dir="ltr" value="{{ old('bank_card', $s['bank_card']) }}">
            <label for="bank_sheba" class="form-label">شماره شبا</label>
            <input id="bank_sheba" name="bank_sheba" class="form-control" dir="ltr" value="{{ old('bank_sheba', $s['bank_sheba']) }}" placeholder="IR...">
        </div>
        <button class="btn btn-brand btn-lg">ذخیره‌ی تنظیمات</button>
    </div>

    <div class="col-xl-7">
        <div class="a-card p-3 h-100">
            <h2 class="h6 fw-bold">درگاه‌های پرداخت</h2>
            <p class="small text-secondary">هر درگاهی که روشن باشد در صفحه‌ی پرداخت به مشتری نمایش داده می‌شود.</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" name="zarinpal_enabled" value="1" id="zarinpal_enabled" @checked(old('zarinpal_enabled', $s['zarinpal_enabled'] ?? '1') == '1')>
                            <label class="form-check-label fw-bold" for="zarinpal_enabled">زرین‌پال</label>
                        </div>
                        <label for="zarinpal_merchant" class="form-label">مرچنت کد</label>
                        <input id="zarinpal_merchant" name="zarinpal_merchant" class="form-control mb-2" dir="ltr" value="{{ old('zarinpal_merchant', $s['zarinpal_merchant']) }}" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" name="zarinpal_sandbox" value="1" id="zarinpal_sandbox" @checked(old('zarinpal_sandbox', $s['zarinpal_sandbox'] ?? '1') == '1')>
                            <label class="form-check-label" for="zarinpal_sandbox">حالت آزمایشی (سندباکس)</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" name="zibal_enabled" value="1" id="zibal_enabled" @checked(old('zibal_enabled', $s['zibal_enabled']) == '1')>
                            <label class="form-check-label fw-bold" for="zibal_enabled">زیبال</label>
                        </div>
                        <label for="zibal_merchant" class="form-label">مرچنت</label>
                        <input id="zibal_merchant" name="zibal_merchant" class="form-control" dir="ltr" value="{{ old('zibal_merchant', $s['zibal_merchant']) }}">
                        <div class="form-text">برای تست، مقدار <code>zibal</code> را بگذارید.</div>
                    </div>
                </div>
            </div>
            <div class="form-check form-switch mt-3">
                <input class="form-check-input" type="checkbox" role="switch" name="transfer_for_all" value="1" id="transfer_for_all" @checked(old('transfer_for_all', $s['transfer_for_all']) == '1')>
                <label class="form-check-label" for="transfer_for_all">کارت به کارت برای همه‌ی مشتریان (نه فقط همکاران)</label>
            </div>
            <p class="form-text mb-0">آدرس بازگشت زیبال: <code dir="ltr">{{ route('payment.callback', ['gateway' => 'zibal']) }}</code></p>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="a-card p-3 h-100">
            <h2 class="h6 fw-bold">تجربه‌ی کاربری</h2>
            <label for="announcement" class="form-label">نوار اطلاع‌رسانی بالای سایت</label>
            <input id="announcement" name="announcement" class="form-control mb-3" maxlength="200" value="{{ old('announcement', $s['announcement']) }}" placeholder="خالی = نمایش داده نمی‌شود">
            <label for="support_telegram" class="form-label">آیدی تلگرام پشتیبانی</label>
            <input id="support_telegram" name="support_telegram" class="form-control mb-3" dir="ltr" value="{{ old('support_telegram', $s['support_telegram']) }}" placeholder="@siko_support">
            <label for="support_whatsapp" class="form-label">شماره واتساپ پشتیبانی</label>
            <input id="support_whatsapp" name="support_whatsapp" class="form-control" dir="ltr" inputmode="numeric" value="{{ old('support_whatsapp', $s['support_whatsapp']) }}" placeholder="09121234567">
        </div>
    </div>

    <div class="col-12">
        <div class="a-card p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h2 class="h6 fw-bold mb-0">باشگاه مشتریان (امتیاز)</h2>
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" role="switch" name="club_enabled" value="1" id="club_enabled" @checked(old('club_enabled', $s['club_enabled']) == '1')>
                    <label class="form-check-label" for="club_enabled">باشگاه فعال باشد</label>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <label for="points_earn_per" class="form-label">هر چند تومان خرید = ۱ امتیاز</label>
                    <input id="points_earn_per" name="points_earn_per" class="form-control" inputmode="numeric" dir="ltr" value="{{ old('points_earn_per', $s['points_earn_per'] ?? 10000) }}">
                </div>
                <div class="col-6 col-lg-3">
                    <label for="point_value" class="form-label">ارزش هر امتیاز (تومان)</label>
                    <input id="point_value" name="point_value" class="form-control" inputmode="numeric" dir="ltr" value="{{ old('point_value', $s['point_value'] ?? 100) }}">
                </div>
                <div class="col-6 col-lg-3">
                    <label for="points_min_redeem" class="form-label">حداقل امتیاز برای استفاده</label>
                    <input id="points_min_redeem" name="points_min_redeem" class="form-control" inputmode="numeric" dir="ltr" value="{{ old('points_min_redeem', $s['points_min_redeem'] ?? 100) }}">
                </div>
                <div class="col-6 col-lg-3">
                    <label for="points_max_percent" class="form-label">حداکثر درصد سبد با امتیاز</label>
                    <input id="points_max_percent" name="points_max_percent" class="form-control" inputmode="numeric" dir="ltr" value="{{ old('points_max_percent', $s['points_max_percent'] ?? 50) }}">
                </div>
            </div>
            <p class="form-text mb-0">امتیاز بعد از پرداخت سفارش (یا تأیید واریز) داده می‌شود و با لغو سفارش برمی‌گردد. مثال پیش‌فرض: هر ۱۰٬۰۰۰ تومان = ۱ امتیاز، هر امتیاز = ۱۰۰ تومان (۱٪ بازگشت خرید).</p>
        </div>
    </div>

    <div class="col-12">
        <div class="a-card p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h2 class="h6 fw-bold mb-0">پیامک (IPPanel — ارسال با الگو)</h2>
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" role="switch" name="sms_enabled" value="1" id="sms_enabled" @checked(old('sms_enabled', $s['sms_enabled']) == '1')>
                    <label class="form-check-label" for="sms_enabled">ارسال پیامک فعال باشد</label>
                </div>
            </div>
            <p class="small text-secondary">در پنل IPPanel از «توسعه‌دهندگان › کلیدهای دسترسی» کلید API بسازید و برای هر پیام یک الگو تعریف کنید. نام متغیرهای الگو باید دقیقاً همان‌هایی باشد که کنار هر فیلد نوشته شده.</p>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="sms_api_key" class="form-label">کلید API</label>
                    <input id="sms_api_key" name="sms_api_key" type="password" class="form-control" dir="ltr" autocomplete="off"
                           placeholder="{{ $hasApiKey ? '•••••••• (ذخیره شده — برای تغییر، کلید جدید وارد کنید)' : '' }}">
                </div>
                <div class="col-md-4">
                    <label for="sms_sender" class="form-label">شماره فرستنده</label>
                    <input id="sms_sender" name="sms_sender" class="form-control" dir="ltr" value="{{ old('sms_sender', $s['sms_sender']) }}" placeholder="+983000505">
                </div>
                <div class="col-md-4">
                    <label for="sms_admin_mobile" class="form-label">موبایل مدیر (اطلاع سفارش جدید)</label>
                    <input id="sms_admin_mobile" name="sms_admin_mobile" class="form-control" dir="ltr" inputmode="numeric" value="{{ old('sms_admin_mobile', $s['sms_admin_mobile']) }}" placeholder="09121234567">
                </div>
                <div class="col-md-6">
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="cart_reminders_enabled" value="1" id="cart_reminders_enabled" @checked(old('cart_reminders_enabled', $s['cart_reminders_enabled'] ?? '0') == '1')>
                        <label class="form-check-label" for="cart_reminders_enabled">یادآوری سبدهای رهاشده فعال باشد (فقط با رضایت مشتری)</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="cart_reminder_hours" class="form-label">چند ساعت پس از آخرین فعالیت یادآوری شود؟</label>
                    <input id="cart_reminder_hours" name="cart_reminder_hours" type="number" min="1" max="168" class="form-control" dir="ltr" value="{{ old('cart_reminder_hours', $s['cart_reminder_hours'] ?? 4) }}">
                </div>
                @foreach([
                    'pattern_otp' => ['کد ورود', 'code'],
                    'pattern_order_placed' => ['ثبت سفارش (واریز بانکی)', 'name، order، amount'],
                    'pattern_order_paid' => ['پرداخت موفق', 'order، amount'],
                    'pattern_order_shipped' => ['ارسال سفارش', 'order، tracking'],
                    'pattern_wholesale_approved' => ['تأیید همکاری', 'name'],
                    'pattern_admin_new_order' => ['سفارش جدید برای مدیر', 'order، amount، name'],
                    'pattern_back_in_stock' => ['موجود شدن کالا', 'product'],
                    'pattern_cart_reminder' => ['یادآوری سبد خرید', 'name، count، cart_url'],
                ] as $key => [$label, $vars])
                    <div class="col-md-6 col-xl-3">
                        <label for="{{ $key }}" class="form-label">{{ $label }}</label>
                        <input id="{{ $key }}" name="{{ $key }}" class="form-control" dir="ltr" value="{{ old($key, $s[$key]) }}" placeholder="کد الگو">
                        <div class="form-text">متغیرها: <span dir="ltr">{{ $vars }}</span></div>
                    </div>
                @endforeach
            </div>
            <button class="btn btn-brand mt-3">ذخیره‌ی تنظیمات پیامک</button>
        </div>
    </div>
</form>

{{-- Separate form: send a test with the OTP pattern --}}
<form method="POST" action="{{ route('admin.settings.sms-test') }}" class="a-card p-3 mt-4 d-flex flex-wrap align-items-end gap-2">
    @csrf
    <div>
        <label for="test_mobile" class="form-label">ارسال پیامک آزمایشی (الگوی کد ورود با کد ۱۲۳۴۵)</label>
        <input id="test_mobile" name="test_mobile" class="form-control" dir="ltr" inputmode="numeric" placeholder="09121234567" required>
    </div>
    <button class="btn btn-light">ارسال آزمایشی</button>
</form>
@endsection
