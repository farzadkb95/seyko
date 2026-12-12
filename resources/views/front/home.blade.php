@extends('layouts.front')
@section('title', setting('site_name', 'سیکو').' | لوازم تحریر منتخب')
@section('description', setting('tagline', 'لوازم تحریر منتخب برای نوشتن، ساختن و فکرهای تازه.'))

@section('content')
<div class="home-redesign">
    {{-- Bubble hero: soft pink atmosphere with a product-led, accessible shopping path. --}}
    @php($heroProduct = $featured->first() ?? $latest->first())
    <section class="home-hero home-bubble-hero" aria-labelledby="home-title">
        <div class="container home-hero-inner">
            <div class="row align-items-center g-3 g-lg-5">
                <div class="col-lg-6 order-1 home-copy-column">
                    <p class="home-eyebrow"><span></span> دنیای نوشت‌افزار سیکو</p>
                    <h1 id="home-title" class="home-title">یه صفحه‌ی تازه،<br><em>یه شروع قشنگ.</em></h1>
                    <p class="home-lead">برای ایده‌هایی که ارزش نوشتن دارن؛ دفترها و نوشت‌افزارهایی با انتخابی دوست‌داشتنی و کیفیتی که می‌مونه.</p>
                    <div class="d-flex flex-wrap gap-2 gap-sm-3 align-items-center mt-4">
                        <a href="{{ route('shop.index') }}" class="btn home-cta">دیدن محصولات <i class="bi bi-arrow-left" aria-hidden="true"></i></a>
                        <a href="{{ route('register', ['wholesale' => 1]) }}" class="home-secondary">خرید عمده <i class="bi bi-arrow-up-left" aria-hidden="true"></i></a>
                    </div>
                    <div class="home-trust-row"><span><i class="bi bi-truck" aria-hidden="true"></i> ارسال سراسری</span><span><i class="bi bi-shield-check" aria-hidden="true"></i> پرداخت امن</span><span><i class="bi bi-chat-dots" aria-hidden="true"></i> همراه خریدت هستیم</span></div>
                </div>
                <div class="col-lg-6 order-2 home-art-column">
                    <div class="home-product-stage home-bubble-stage">
                        <span class="home-bubble bubble-one" aria-hidden="true"></span>
                        <span class="home-bubble bubble-two" aria-hidden="true"></span>
                        <span class="home-bubble bubble-three" aria-hidden="true"></span>
                        <span class="home-bubble-note" aria-hidden="true"><i class="bi bi-stars"></i><span>لحظه‌های<br>رنگی‌تر</span></span>
                        @if($heroProduct)
                            <a class="home-feature-image home-bubble-product" href="{{ route('shop.show', $heroProduct->slug) }}" aria-label="مشاهده‌ی {{ $heroProduct->name }}">
                                <img src="{{ $heroProduct->imageUrl() }}" alt="{{ $heroProduct->name }}" fetchpriority="high">
                            </a>
                            @if($heroProduct->hasDiscount() && ! auth()->user()?->isWholesale())
                                <span class="home-sale-bubble">{{ fa_num($heroProduct->discountPercent()) }}٪<small>تخفیف</small></span>
                            @endif
                            <a class="home-product-glass home-product-card" href="{{ route('shop.show', $heroProduct->slug) }}">
                                <span class="home-product-kicker">پیشنهاد امروز سیکو</span>
                                <span class="home-product-name">{{ $heroProduct->name }}</span>
                                <span class="home-product-price">{{ toman($heroProduct->priceFor(auth()->user())) }}</span>
                                <span class="home-product-arrow" aria-hidden="true"><i class="bi bi-arrow-up-left"></i></span>
                            </a>
                        @else
                            <div class="home-stage-object" aria-hidden="true"><i class="bi bi-pencil-fill"></i></div>
                            <div class="home-product-glass home-empty-glass"><span class="home-product-kicker">با دقت انتخاب شده</span><span class="home-product-name">ابزار فکرهای تازه</span></div>
                        @endif
                    </div>
                </div>
            </div>
            <a href="#homeCategories" class="home-scroll-cue"><span>با دسته‌بندی‌ها شروع کن</span><i class="bi bi-arrow-down" aria-hidden="true"></i></a>
        </div>
    </section>

    @if($banners->isNotEmpty())
        <section class="sk-section home-banner-section" aria-label="پیشنهادهای فروشگاه">
            <div class="container">
                <div id="homeBanners" class="carousel slide sk-banners" data-bs-ride="carousel" data-bs-interval="5000">
                    @if($banners->count() > 1)
                        <div class="carousel-indicators">
                            @foreach($banners as $b)<button type="button" data-bs-target="#homeBanners" data-bs-slide-to="{{ $loop->index }}" @if($loop->first) class="active" aria-current="true" @endif aria-label="بنر {{ fa_num($loop->iteration) }}"></button>@endforeach
                        </div>
                    @endif
                    <div class="carousel-inner">
                        @foreach($banners as $b)
                            <div class="carousel-item @if($loop->first) active @endif">
                                <a href="{{ $b->link ?: route('shop.index') }}" class="d-block">
                                    <img src="{{ $b->url() }}" class="d-block w-100" alt="{{ $b->title }}" @unless($loop->first) loading="lazy" @endunless>
                                    @if($b->title)<div class="sk-banner-caption"><b>{{ $b->title }}</b>@if($b->subtitle)<span>{{ $b->subtitle }}</span>@endif</div>@endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                    @if($banners->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#homeBanners" data-bs-slide="prev" aria-label="قبلی"><span class="carousel-control-prev-icon" aria-hidden="true"></span></button>
                        <button class="carousel-control-next" type="button" data-bs-target="#homeBanners" data-bs-slide="next" aria-label="بعدی"><span class="carousel-control-next-icon" aria-hidden="true"></span></button>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <section class="home-benefits" aria-label="مزیت‌های خرید از سیکو">
        <div class="container"><div class="home-benefit-row">
            <div><i class="bi bi-box-seam" aria-hidden="true"></i><span>ارسال به سراسر ایران</span></div>
            <div><i class="bi bi-patch-check" aria-hidden="true"></i><span>انتخاب باکیفیت</span></div>
            <div><i class="bi bi-shop" aria-hidden="true"></i><span>قیمت ویژه‌ی همکاران</span></div>
            <div><i class="bi bi-shield-check" aria-hidden="true"></i><span>پرداخت امن</span></div>
        </div></div>
    </section>

    @if($categories->isNotEmpty())
        <section class="sk-section home-section home-categories">
            <div class="container">
                <div class="sk-section-head"><div><p class="home-section-kicker">مرور مجموعه</p><h2 class="sk-section-title">از دسته‌بندی‌ها شروع کنید</h2></div><a href="{{ route('shop.index') }}" class="home-text-link">همه‌ی محصولات <i class="bi bi-arrow-left" aria-hidden="true"></i></a></div>
                <div class="cat-strip">
                    @foreach($categories as $cat)
                        <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="cat-chip"><span class="dot">@if($cat->imageUrl())<img src="{{ $cat->imageUrl() }}" alt="" loading="lazy">@else<i class="bi bi-grid" aria-hidden="true"></i>@endif</span>{{ $cat->name }}<i class="bi bi-arrow-up-left cat-arrow" aria-hidden="true"></i></a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($featured->isNotEmpty())
        <section class="sk-section home-section home-featured">
            <div class="container">
                <div class="sk-section-head"><div><p class="home-section-kicker">چیزهایی که دوست‌داریم</p><h2 class="sk-section-title">محبوب‌های سیکو</h2></div><a href="{{ route('shop.index') }}" class="home-text-link">مشاهده‌ی همه <i class="bi bi-arrow-left" aria-hidden="true"></i></a></div>
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">@foreach($featured as $product)<div class="col">@include('partials.product-card')</div>@endforeach</div>
            </div>
        </section>
    @endif

    <section class="home-story-band">
        <div class="container"><div class="home-story-glass"><p class="home-section-kicker">داستان سیکو</p><h2>ابزار خوب، جا برای ایده می‌سازد.</h2><div class="home-story-copy">{!! nl2br(e(setting('about'))) !!}</div></div></div>
    </section>

    <section class="sk-section home-section home-latest">
        <div class="container">
            <div class="sk-section-head"><div><p class="home-section-kicker">تازه از راه رسیده</p><h2 class="sk-section-title">تازه‌رسیده‌ها</h2></div><a href="{{ route('shop.index') }}" class="home-text-link">دیدن مجموعه <i class="bi bi-arrow-left" aria-hidden="true"></i></a></div>
            @if($latest->isEmpty())<div class="home-empty-state"><i class="bi bi-box-seam" aria-hidden="true"></i><p class="mb-0">محصولات تازه به‌زودی اضافه می‌شوند.</p></div>
            @else<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">@foreach($latest as $product)<div class="col">@include('partials.product-card')</div>@endforeach</div>@endif
        </div>
    </section>

    <section class="sk-section home-b2b-section">
        <div class="container"><div class="home-b2b row g-4 align-items-center mx-0">
            <div class="col-lg-8"><p class="home-section-kicker">برای کسب‌وکارها</p><h2>فروشگاه‌تان را با انتخاب‌های بهتر کامل کنید.</h2><p>برای دسترسی به قیمت همکاری، ثبت سفارش عمده و پیگیری یک‌جا درخواست حساب همکار بدهید.</p></div>
            <div class="col-lg-4 text-lg-start"><a href="{{ route('register', ['wholesale' => 1]) }}" class="btn home-b2b-cta">درخواست حساب همکاری <i class="bi bi-arrow-left" aria-hidden="true"></i></a></div>
        </div></div>
    </section>
</div>
@endsection
