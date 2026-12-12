@extends('layouts.front')
@section('title', 'ورود با کد پیامکی | '.setting('site_name', 'سیکو'))

@section('content')
<div class="container py-5" style="max-width: 440px">
    <div class="sk-card p-4">
        <h1 class="h2 text-center mb-2">کد پیامک‌شده را وارد کن</h1>
        <p class="text-center text-muted-sk">فرستاده شد به <span dir="ltr">{{ fa_num($mobile) }}</span></p>
        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf
            <label for="code" class="form-label">کد ۵ رقمی</label>
            <input id="code" name="code" class="form-control form-control-lg text-center mb-3 otp-input" required inputmode="numeric"
                   autocomplete="one-time-code" maxlength="5" dir="ltr" autofocus>
            @if($isNew)
                <label for="name" class="form-label">نام و نام خانوادگی (برای ساخت حساب)</label>
                <input id="name" name="name" class="form-control mb-3" required value="{{ old('name') }}" autocomplete="name">
            @endif
            <button class="btn btn-sk w-100">{{ $isNew ? 'ساخت حساب و ورود' : 'ورود' }}</button>
        </form>
        <form method="POST" action="{{ route('otp.send') }}" class="text-center mt-3">
            @csrf
            <input type="hidden" name="mobile" value="{{ $mobile }}">
            <button class="btn btn-link p-0" id="resend" disabled>ارسال دوباره‌ی کد (<span id="timer">۶۰</span>)</button>
        </form>
        <p class="text-center mt-2 mb-0"><a href="{{ route('login') }}">تغییر شماره</a></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
  // 60-second countdown before "resend" unlocks (server enforces it too)
  let left = 60; const t = document.getElementById('timer'), b = document.getElementById('resend');
  const fa = n => String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);
  const tick = setInterval(() => { left--; t.textContent = fa(left); if (left <= 0) { clearInterval(tick); b.disabled = false; b.textContent = 'ارسال دوباره‌ی کد'; } }, 1000);
</script>
@endpush
