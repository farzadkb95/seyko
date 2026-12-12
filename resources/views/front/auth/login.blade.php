@extends('layouts.front')
@section('title', 'ورود | '.setting('site_name', 'سیکو'))

@section('content')
<div class="container py-5" style="max-width: 440px">
    <div class="sk-card p-4">
        <h1 class="h2 text-center mb-3">ورود به سیکو</h1>

        @php($otpAvailable = app(\App\Services\SmsService::class)->enabled() || app()->isLocal())
        @if($otpAvailable)
            {{-- SMS code login (also the "forgot password" path) --}}
            <form method="POST" action="{{ route('otp.send') }}" class="mb-3">
                @csrf
                <label for="otp-mobile" class="form-label">ورود سریع با کد پیامکی</label>
                <div class="d-flex gap-2">
                    <input id="otp-mobile" name="mobile" class="form-control" required inputmode="numeric" dir="ltr" value="{{ old('mobile') }}" placeholder="09121234567" autocomplete="tel">
                    <button class="btn btn-sk text-nowrap">دریافت کد</button>
                </div>
                <div class="form-text">اگر حساب نداری، با همین کد ساخته می‌شود.</div>
            </form>
            <div class="sk-divider"><span>یا با رمز عبور</span></div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="mobile" class="form-label">شماره موبایل</label>
            <input id="mobile" name="mobile" class="form-control mb-3" required inputmode="numeric" dir="ltr" value="{{ old('mobile') }}" placeholder="09121234567" autocomplete="username" autofocus>
            <label for="password" class="form-label">رمز عبور</label>
            <input id="password" type="password" name="password" class="form-control mb-3" required autocomplete="current-password">
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                <label class="form-check-label" for="remember">مرا به خاطر بسپار</label>
            </div>
            <button class="btn btn-sk w-100">ورود</button>
        </form>
        @if($otpAvailable)<p class="text-center small mt-3 mb-1">رمزت را فراموش کرده‌ای؟ با کد پیامکی وارد شو و از «حساب من» رمز جدید بگذار.</p>@endif
        <p class="text-center mt-3 mb-0">حساب نداری؟ <a href="{{ route('register') }}" class="fw-bold">ثبت‌نام کن</a></p>
    </div>
</div>
@endsection
