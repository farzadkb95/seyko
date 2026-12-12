@extends('layouts.front')
@section('title', 'تماس با ما | '.setting('site_name', 'سیکو'))
@section('description', 'راه‌های ارتباط با سیکو و ارسال پیام به پشتیبانی فروشگاه.')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 1080px">
    <nav aria-label="مسیر صفحه" class="small mb-3"><a href="{{ route('home') }}">خانه</a><span class="mx-2 text-secondary">/</span><span aria-current="page">تماس با ما</span></nav>
    <header class="mb-4"><p class="sk-page-kicker">پشتیبانی سیکو</p><h1 class="display-6 fw-bold mb-2">چطور می‌تونیم کمکت کنیم؟</h1><p class="text-muted-sk mb-0">از چت آنلاین استفاده کن یا پیامت رو بفرست؛ در اولین فرصت پاسخ می‌دیم.</p></header>

    <div class="row g-4">
        <div class="col-lg-5">
            <section class="sk-contact-panel h-100" aria-labelledby="contact-options-title">
                <h2 class="h5 fw-bold mb-3" id="contact-options-title">راه‌های ارتباطی</h2>
                @if(setting('phone'))<a class="sk-contact-method" href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}"><i class="bi bi-telephone" aria-hidden="true"></i><span><b>تلفن</b><span dir="ltr">{{ setting('phone') }}</span></span></a>@endif
                @if(setting('email'))<a class="sk-contact-method" href="mailto:{{ setting('email') }}"><i class="bi bi-envelope" aria-hidden="true"></i><span><b>ایمیل</b><span dir="ltr">{{ setting('email') }}</span></span></a>@endif
                @if(setting('address'))<div class="sk-contact-method"><i class="bi bi-geo-alt" aria-hidden="true"></i><span><b>نشانی</b><span>{{ setting('address') }}</span></span></div>@endif
                @if(setting('instagram'))<a class="sk-contact-method" href="https://instagram.com/{{ ltrim(setting('instagram'), '@') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram" aria-hidden="true"></i><span><b>اینستاگرام</b><span dir="ltr">{{ setting('instagram') }}</span></span></a>@endif
                <button type="button" class="btn btn-sk-outline w-100 mt-3" data-open-live-chat><i class="bi bi-chat-dots me-1" aria-hidden="true"></i>شروع گفتگوی آنلاین</button>
                @if(! setting('phone') && ! setting('email') && ! setting('address') && ! setting('instagram'))<p class="small text-muted-sk mt-3 mb-0">برای راهنمایی، از فرم پیام استفاده کنید یا گفتگوی آنلاین را باز کنید.</p>@endif
            </section>
        </div>
        <div class="col-lg-7">
            <section class="sk-card p-3 p-lg-4" aria-labelledby="contact-form-title">
                <h2 class="h5 fw-bold mb-1" id="contact-form-title">برای ما پیام بگذار</h2>
                <p class="small text-muted-sk mb-3">شماره‌ی موبایل یا ایمیل را وارد کن تا بتوانیم پاسخ بدهیم.</p>
                <form method="POST" action="{{ route('contact.store') }}" class="row g-3">
                    @csrf
                    <div class="col-12 col-md-6"><label class="form-label" for="contact-name">نام</label><input id="contact-name" name="name" class="form-control" maxlength="120" autocomplete="name" value="{{ old('name', auth()->user()?->name) }}" required>@error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                    <div class="col-12 col-md-6"><label class="form-label" for="contact-subject">موضوع</label><input id="contact-subject" name="subject" class="form-control" maxlength="160" value="{{ old('subject') }}" required>@error('subject')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                    <div class="col-12 col-md-6"><label class="form-label" for="contact-mobile">موبایل <span class="text-muted-sk small">(اختیاری)</span></label><input id="contact-mobile" name="mobile" class="form-control" inputmode="tel" dir="ltr" autocomplete="tel" placeholder="09121234567" value="{{ old('mobile', auth()->user()?->mobile) }}">@error('mobile')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                    <div class="col-12 col-md-6"><label class="form-label" for="contact-email">ایمیل <span class="text-muted-sk small">(اختیاری)</span></label><input id="contact-email" name="email" type="email" class="form-control" dir="ltr" autocomplete="email" value="{{ old('email') }}">@error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                    <div class="col-12"><label class="form-label" for="contact-message">متن پیام</label><textarea id="contact-message" name="message" rows="5" maxlength="5000" class="form-control" required>{{ old('message') }}</textarea>@error('message')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                    <div class="col-12 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2"><button class="btn btn-sk" type="submit">ارسال پیام <i class="bi bi-arrow-left ms-1" aria-hidden="true"></i></button><span class="small text-muted-sk">اطلاعات شما فقط برای پاسخ به همین پیام استفاده می‌شود.</span></div>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection
