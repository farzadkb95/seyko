@extends('layouts.front')
@section('title', 'ثبت‌نام | '.setting('site_name', 'سیکو'))

@section('content')
<div class="container py-5" style="max-width: 480px">
    <div class="sk-card p-4">
        <h1 class="h2 text-center mb-3">ساخت حساب</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name" class="form-label">نام و نام خانوادگی</label>
            <input id="name" name="name" class="form-control mb-3" required value="{{ old('name') }}" autocomplete="name">
            <label for="mobile" class="form-label">شماره موبایل</label>
            <input id="mobile" name="mobile" class="form-control mb-3" required inputmode="numeric" dir="ltr" value="{{ old('mobile') }}" placeholder="09121234567" autocomplete="tel">
            <label for="password" class="form-label">رمز عبور (حداقل ۸ کاراکتر)</label>
            <input id="password" type="password" name="password" class="form-control mb-3" required autocomplete="new-password">
            <label for="password_confirmation" class="form-label">تکرار رمز عبور</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control mb-3" required autocomplete="new-password">

            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" name="wholesale" value="1" id="wholesale"
                       @checked(old('wholesale', $wholesale)) data-bs-toggle="collapse" data-bs-target="#b2bFields" aria-controls="b2bFields">
                <label class="form-check-label fw-bold" for="wholesale">فروشگاه دارم و می‌خواهم عمده خرید کنم</label>
            </div>
            <div class="collapse @if(old('wholesale', $wholesale)) show @endif" id="b2bFields">
                <label for="company_name" class="form-label">نام فروشگاه یا شرکت</label>
                <input id="company_name" name="company_name" class="form-control mb-3" value="{{ old('company_name') }}">
                <label for="national_id" class="form-label">شناسه ملی / کد اقتصادی (اختیاری)</label>
                <input id="national_id" name="national_id" class="form-control mb-3" dir="ltr" value="{{ old('national_id') }}">
            </div>
            <button class="btn btn-sk w-100 mt-2">ساخت حساب</button>
        </form>
        <p class="text-center mt-3 mb-0">قبلاً ثبت‌نام کرده‌ای؟ <a href="{{ route('login') }}" class="fw-bold">وارد شو</a></p>
    </div>
</div>
@endsection
