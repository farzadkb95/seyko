@extends('layouts.front')
@section('title', 'درباره‌ی ما | '.setting('site_name', 'سیکو'))
@section('description', setting('tagline', 'با داستان و ارزش‌های سیکو آشنا شوید.'))

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 1080px">
    <nav aria-label="مسیر صفحه" class="small mb-3"><a href="{{ route('home') }}">خانه</a><span class="mx-2 text-secondary">/</span><span aria-current="page">درباره‌ی ما</span></nav>
    <section class="sk-about-hero p-4 p-lg-5 mb-4">
        <p class="sk-page-kicker mb-2">داستان سیکو</p>
        <h1 class="display-5 fw-bold mb-3">چیزهای کوچک، شروع ایده‌های بزرگ.</h1>
        <p class="lead mb-0">{{ setting('tagline', 'نوشت‌افزارهایی برای فکرهای تازه و روزهای پُرایده.') }}</p>
        <div class="sk-about-orb" aria-hidden="true"><i class="bi bi-journal-richtext"></i></div>
    </section>

    <section class="sk-about-story sk-card p-4 p-lg-5 mb-4" aria-labelledby="about-story-title">
        <p class="sk-page-kicker">از کجا شروع شد</p>
        <h2 class="h3 fw-bold mb-3" id="about-story-title">سیکو، برای حال خوبِ نوشتن</h2>
        <div class="sk-about-copy">{!! nl2br(e(setting('about', 'سیکو با یک ایده‌ی ساده شروع شد: نوشت‌افزار خوب می‌تواند به لحظه‌های هر روز رنگ و انگیزه بدهد. امروز کنار شما هستیم تا ابزار مناسب ایده‌ی بعدی‌تان را پیدا کنید.'))) !!}</div>
    </section>

    <section aria-labelledby="about-values-title" class="mb-4">
        <p class="sk-page-kicker">قول ما به شما</p>
        <h2 class="h3 fw-bold mb-3" id="about-values-title">خریدی راحت و مطمئن</h2>
        <div class="row g-3">
            <div class="col-md-4"><article class="sk-about-value h-100"><span><i class="bi bi-patch-check" aria-hidden="true"></i></span><h3 class="h6 fw-bold">انتخاب با دقت</h3><p class="mb-0">محصولات کاربردی و خوش‌ساخت برای استفاده‌ی روزمره.</p></article></div>
            <div class="col-md-4"><article class="sk-about-value h-100"><span><i class="bi bi-box-seam" aria-hidden="true"></i></span><h3 class="h6 fw-bold">ارسال روشن و پیگیری‌پذیر</h3><p class="mb-0">هزینه و روش ارسال را پیش از نهایی کردن سفارش می‌بینید.</p></article></div>
            <div class="col-md-4"><article class="sk-about-value h-100"><span><i class="bi bi-chat-dots" aria-hidden="true"></i></span><h3 class="h6 fw-bold">پشتیبانی همراه شما</h3><p class="mb-0">هر پرسشی داشتید، از چت آنلاین یا صفحه‌ی تماس با ما بپرسید.</p></article></div>
        </div>
    </section>

    <div class="sk-about-cta d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-4">
        <div><h2 class="h5 fw-bold mb-1">آماده‌ی شروعی تازه‌ای؟</h2><p class="mb-0">محصول مورد علاقه‌ات را در مجموعه‌ی سیکو پیدا کن.</p></div>
        <a class="btn btn-sk flex-shrink-0" href="{{ route('shop.index') }}">رفتن به فروشگاه <i class="bi bi-arrow-left ms-1" aria-hidden="true"></i></a>
    </div>
</div>
@endsection
