@extends('layouts.front')
@section('title', setting('site_name', 'سیکو').' | لوازم تحریر فانتزی')

@section('content')
<section class="sk-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h1 class="sk-hero-title">{{ setting('tagline', 'جذاب‌ترین لوازم تحریر فانتزی و باکیفیت') }}</h1>
                <p class="sk-hero-lead">سیکو دنبال اینه براتون شادی بسازه و شما رو خوشحال کنه.</p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('shop.index') }}" class="btn btn-sk btn-lg">دیدن محصولات</a>
                    <a href="{{ route('register', ['wholesale' => 1]) }}" class="btn btn-sk-outline btn-lg">خرید عمده برای فروشگاه‌ها</a>
                </div>
            </div>
            <div class="col-lg-6">
                {{-- Signature element: die-cut stickers on dotted paper --}}
                <div class="sticker-sheet" aria-hidden="true">
                    <div class="sticker s1"><div><span class="emoji">📒</span><small>دفتر</small></div></div>
                    <div class="sticker s2"><div><span class="emoji">✏️</span><small>مداد</small></div></div>
                    <div class="sticker s3"><div><span class="emoji">🌈</span><small>استیکر</small></div></div>
                    <div class="sticker s4"><div><span class="emoji">🎀</span><small>کادویی</small></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($banners->isNotEmpty())
<section class="sk-section pb-0">
    <div class="container">
        <div id="homeBanners" class="carousel slide sk-banners" data-bs-ride="carousel" data-bs-interval="5000">
            @if($banners->count() > 1)
                <div class="carousel-indicators">
                    @foreach($banners as $b)
                        <button type="button" data-bs-target="#homeBanners" data-bs-slide-to="{{ $loop->index }}" @if($loop->first) class="active" aria-current="true" @endif aria-label="بنر {{ fa_num($loop->iteration) }}"></button>
                    @endforeach
                </div>
            @endif
            <div class="carousel-inner">
                @foreach($banners as $b)
                    <div class="carousel-item @if($loop->first) active @endif">
                        <a href="{{ $b->link ?: route('shop.index') }}" class="d-block">
                            <img src="{{ $b->url() }}" class="d-block w-100" alt="{{ $b->title }}" @unless($loop->first) loading="lazy" @endunless>
                            @if($b->title)
                                <div class="sk-banner-caption">
                                    <b>{{ $b->title }}</b>
                                    @if($b->subtitle)<span>{{ $b->subtitle }}</span>@endif
                                </div>
                            @endif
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

<section class="sk-section pb-0">
    <div class="container">
        <div class="sk-perks">
            <div class="sk-perk"><i class="bi bi-truck"></i>ارسال به سراسر ایران</div>
            <div class="sk-perk"><i class="bi bi-patch-check"></i>کیفیت تضمین‌شده</div>
            <div class="sk-perk"><i class="bi bi-shop"></i>قیمت ویژه‌ی همکاران</div>
            <div class="sk-perk"><i class="bi bi-shield-lock"></i>پرداخت امن آنلاین</div>
        </div>
    </div>
</section>

@if($categories->isNotEmpty())
<section class="sk-section pb-0">
    <div class="container">
        <div class="sk-section-head"><h2 class="sk-section-title">از کجا شروع کنیم؟</h2></div>
        <div class="cat-strip">
            @foreach($categories as $cat)
                <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="cat-chip">
                    <span class="dot">@if($cat->imageUrl())<img src="{{ $cat->imageUrl() }}" alt="">@else ✿ @endif</span>{{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($featured->isNotEmpty())
<section class="sk-section">
    <div class="container">
        <div class="sk-section-head">
            <h2 class="sk-section-title">محبوب‌های سیکو</h2>
            <a href="{{ route('shop.index') }}" class="fw-bold">همه‌ی محصولات</a>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">
            @foreach($featured as $product)<div class="col">@include('partials.product-card')</div>@endforeach
        </div>
    </div>
</section>
@endif

<section class="sk-section">
    <div class="container">
        <div class="sk-note">
            <h2 class="sk-section-title mb-3">داستان سیکو</h2>
            {!! nl2br(e(setting('about'))) !!}
        </div>
    </div>
</section>

<section class="sk-section pt-0">
    <div class="container">
        <div class="sk-section-head">
            <h2 class="sk-section-title">تازه رسیده‌ها</h2>
            <a href="{{ route('shop.index') }}" class="fw-bold">همه‌ی محصولات</a>
        </div>
        @if($latest->isEmpty())
            <div class="empty-state sk-card"><div class="emoji">🧸</div><p class="mb-0">به‌زودی محصولات اینجا می‌نشینند.</p></div>
        @else
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">
                @foreach($latest as $product)<div class="col">@include('partials.product-card')</div>@endforeach
            </div>
        @endif
    </div>
</section>

<section class="sk-section pt-0">
    <div class="container">
        <div class="sk-b2b row g-4 align-items-center mx-0">
            <div class="col-lg-7">
                <h2 class="h1">فروشگاه لوازم تحریر دارید؟</h2>
                <ul class="mb-0">
                    <li>بعد از تأیید حساب همکاری، قیمت‌های عمده را می‌بینید.</li>
                    <li>امکان پرداخت با واریز بانکی و دریافت فاکتور رسمی.</li>
                    <li>ارسال کارتنی به شهر شما.</li>
                </ul>
            </div>
            <div class="col-lg-5 text-lg-start">
                <a href="{{ route('register', ['wholesale' => 1]) }}" class="btn btn-sk btn-lg">درخواست حساب همکاری</a>
            </div>
        </div>
    </div>
</section>
@endsection
