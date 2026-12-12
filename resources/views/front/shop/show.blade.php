@extends('layouts.front')
@section('title', ($product->meta_title ?: $product->name).' | '.setting('site_name', 'سیکو'))
@section('description', $product->meta_description ?: $product->short_description)

@php($u = auth()->user())

@section('content')
<div class="container py-4">
    <nav aria-label="مسیر صفحه" class="small mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">محصولات</a></li>
            @if($product->category)<li class="breadcrumb-item"><a href="{{ route('shop.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>@endif
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4 g-lg-5">
        <div class="col-lg-6">
            <div class="gallery-main"><img id="mainImage" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"></div>
            @if($product->images->isNotEmpty())
                <div class="gallery-thumbs d-flex gap-2 mt-3 flex-wrap">
                    <button type="button" class="active" data-src="{{ $product->imageUrl() }}" aria-label="تصویر ۱"><img src="{{ $product->imageUrl() }}" alt=""></button>
                    @foreach($product->images as $img)
                        <button type="button" data-src="{{ $img->url() }}" aria-label="تصویر {{ fa_num($loop->iteration + 1) }}"><img src="{{ $img->url() }}" alt="" loading="lazy"></button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-lg-6">
            <h1 class="mb-2">{{ $product->name }}</h1>
            @if($product->approvedReviews->isNotEmpty())
                <a href="#reviews" class="rating-summary">
                    <span class="stars" aria-hidden="true">@for($s = 1; $s <= 5; $s++)<i class="bi {{ $s <= round($product->rating_avg) ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor</span>
                    {{ fa_num(number_format($product->rating_avg, 1)) }} از ۵ — {{ fa_num($product->approvedReviews->count()) }} نظر
                </a>
            @endif
            @if($product->short_description)<p class="text-muted-sk">{{ $product->short_description }}</p>@endif

            <div class="sk-card p-3 p-lg-4 my-3">
                @if($product->usesWholesalePrice($u))
                    <div class="tag-b2b">قیمت همکار (قیمت مصرف‌کننده: {{ toman($product->retailPrice()) }})</div>
                @elseif($product->hasDiscount())
                    <del class="price-old">{{ toman($product->price) }}</del>
                    <span class="badge rounded-pill" style="background:var(--sk-pink)">{{ fa_num($product->discountPercent()) }}٪</span>
                @endif
                <div class="price fs-3" id="productPrice">{{ toman($product->priceFor($u)) }}</div>

                @if($product->inStock())
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex flex-wrap gap-2 align-items-end mt-3 js-add-cart">
                        @csrf
                        @if($product->has_variants)
                            {{-- Colour / design picker: out-of-stock options are disabled --}}
                            <fieldset class="w-100 mb-1">
                                <legend class="form-label small mb-1">رنگ / طرح: <b id="variantName">انتخاب کنید</b></legend>
                                <div class="variant-picker">
                                    @foreach($product->variants->where('is_active', true) as $v)
                                        <input type="radio" class="btn-check js-variant" name="variant_id" id="v-{{ $v->id }}" value="{{ $v->id }}" required
                                               @disabled($v->stock < 1) data-name="{{ $v->name }}" data-price="{{ $product->priceFor($u) + $v->extra_price }}"
                                               data-stock="{{ $v->stock }}" data-image="{{ $v->imageUrl() }}">
                                        <label class="variant-chip" for="v-{{ $v->id }}">
                                            @if($v->imageUrl())<img src="{{ $v->imageUrl() }}" alt="">@elseif($v->color)<span class="swatch" style="background: {{ $v->color }}"></span>@endif
                                            <span>{{ $v->name }}</span>
                                            @if($v->stock < 1)<small>ناموجود</small>@elseif($v->extra_price)<small>+{{ toman($v->extra_price) }}</small>@endif
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endif
                        <div>
                            <label for="qty" class="form-label small mb-1">تعداد</label>
                            <div class="qty-stepper">
                                <button type="button" class="js-step" data-step="1" aria-label="یکی بیشتر"><i class="bi bi-plus"></i></button>
                                <input id="qty" type="number" name="qty" class="form-control qty-input" min="{{ $product->minQtyFor($u) }}" max="{{ $product->stock }}" value="{{ $product->minQtyFor($u) }}">
                                <button type="button" class="js-step" data-step="-1" aria-label="یکی کمتر"><i class="bi bi-dash"></i></button>
                            </div>
                        </div>
                        <button class="btn btn-sk btn-lg flex-grow-1"><i class="bi bi-bag-plus ms-1"></i> افزودن به سبد</button>
                    </form>
                    @if($product->minQtyFor($u) > 1)
                        <p class="small text-muted-sk mt-2 mb-0">حداقل سفارش همکاران: {{ fa_num($product->minQtyFor($u)) }} عدد</p>
                    @endif
                    @if($product->stock <= 5)<p class="small text-danger mt-2 mb-0">فقط {{ fa_num($product->stock) }} عدد باقی مانده</p>@endif
                @else
                    <p class="text-danger fw-bold mt-3 mb-2">این محصول فعلاً موجود نیست.</p>
                    {{-- Back-in-stock SMS alert --}}
                    <form method="POST" action="{{ route('stock-alert.store', $product) }}" class="d-flex flex-wrap gap-2">
                        @csrf
                        <label for="alert-mobile" class="visually-hidden">شماره موبایل</label>
                        <input id="alert-mobile" name="mobile" class="form-control flex-grow-1" style="max-width: 220px" inputmode="numeric" dir="ltr"
                               placeholder="09121234567" value="{{ old('mobile', auth()->user()?->mobile) }}" required>
                        <button class="btn btn-sk-outline"><i class="bi bi-bell ms-1"></i> موجود شد خبرم کن</button>
                    </form>
                @endif

                @auth
                    @php($wished = in_array($product->id, $wishlistIds ?? []))
                    <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="mt-3">
                        @csrf
                        <button class="btn btn-link p-0 text-decoration-none fw-bold" aria-pressed="{{ $wished ? 'true' : 'false' }}">
                            <i class="bi {{ $wished ? 'bi-heart-fill' : 'bi-heart' }} ms-1"></i>{{ $wished ? 'در علاقه‌مندی‌های توست' : 'افزودن به علاقه‌مندی‌ها' }}
                        </button>
                    </form>
                @endauth
            </div>

            {{-- Tiered wholesale pricing --}}
            @if($product->priceTiers->isNotEmpty())
                @if($u?->isWholesale())
                    <div class="sk-card p-3 mb-3 tier-table">
                        <h2 class="h6 fw-bold mb-2"><i class="bi bi-boxes ms-1"></i> قیمت پلکانی همکاران</h2>
                        <table class="table table-sm mb-1">
                            <thead><tr><th>تعداد</th><th>قیمت هر عدد</th></tr></thead>
                            <tbody>
                                <tr><td>کمتر از {{ fa_num($product->priceTiers->first()->min_qty) }}</td><td>{{ toman($product->priceFor($u)) }}</td></tr>
                                @foreach($product->priceTiers as $t)
                                    <tr><td>{{ fa_num($t->min_qty) }} عدد و بیشتر</td><td class="fw-bold">{{ toman(min($product->priceFor($u), $t->unit_price)) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                        <small class="text-muted-sk">تعداد همه‌ی رنگ‌ها و طرح‌های این محصول با هم حساب می‌شود.</small>
                    </div>
                @else
                    <p class="small mb-3"><i class="bi bi-boxes ms-1"></i> خرید عمده داری؟ با <a href="{{ auth()->check() ? route('account.index').'#wholesale' : route('register', ['wholesale' => 1]) }}">حساب همکاری</a> قیمت پلکانی بگیر.</p>
                @endif
            @endif

            <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
                @if($product->sku)<span class="small text-muted-sk">کد محصول: {{ $product->sku }}</span>@endif
                <button type="button" class="btn btn-link p-0 text-decoration-none js-share" data-title="{{ $product->name }}" data-url="{{ route('shop.show', $product->slug) }}">
                    <i class="bi bi-share ms-1"></i>اشتراک‌گذاری
                </button>
            </div>
            @if($product->description)
                <h2 class="h4 mt-4">توضیحات</h2>
                <div class="lh-lg">{!! nl2br(e($product->description)) !!}</div>
            @endif
        </div>
    </div>

    {{-- Reviews --}}
    <section id="reviews" class="mt-5">
        <h2 class="sk-section-title mb-3">نظر خریدارها</h2>
        <div class="row g-4">
            <div class="col-lg-7">
                @forelse($product->approvedReviews as $review)
                    <article class="review">
                        <div class="d-flex justify-content-between align-items-center">
                            <b>{{ $review->user?->name ?? 'کاربر سیکو' }}</b>
                            <span class="stars small" aria-label="امتیاز {{ fa_num($review->rating) }} از ۵">@for($s = 1; $s <= 5; $s++)<i class="bi {{ $s <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor</span>
                        </div>
                        @if($review->body)<p class="mb-1 mt-2">{{ $review->body }}</p>@endif
                        <small class="text-muted-sk">{{ jdate($review->created_at) }}</small>
                    </article>
                @empty
                    <p class="text-muted-sk">هنوز نظری ثبت نشده. اولین نفر باش!</p>
                @endforelse
            </div>
            <div class="col-lg-5">
                <div class="sk-card p-3 p-lg-4">
                    @auth
                        <form method="POST" action="{{ route('reviews.store', $product) }}">
                            @csrf
                            <fieldset class="mb-3">
                                <legend class="form-label fs-6 fw-bold">امتیاز تو</legend>
                                <div class="star-input">
                                    @for($s = 5; $s >= 1; $s--)
                                        <input type="radio" name="rating" id="star{{ $s }}" value="{{ $s }}" @checked(old('rating', 5) == $s) required>
                                        <label for="star{{ $s }}" aria-label="{{ fa_num($s) }} ستاره"><i class="bi bi-star-fill"></i></label>
                                    @endfor
                                </div>
                            </fieldset>
                            <label for="body" class="form-label fw-bold">نظرت درباره‌ی این محصول</label>
                            <textarea id="body" name="body" rows="3" class="form-control mb-3" maxlength="1000">{{ old('body') }}</textarea>
                            <button class="btn btn-sk w-100">ثبت نظر</button>
                        </form>
                    @else
                        <p class="mb-2">برای ثبت نظر وارد حساب شو.</p>
                        <a href="{{ route('login') }}" class="btn btn-sk-outline">ورود / ثبت‌نام</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    @if($recent->isNotEmpty())
        <section class="mt-5">
            <h2 class="sk-section-title mb-3">اخیراً دیده‌ای</h2>
            <div class="row row-cols-2 row-cols-md-4 g-3">
                @foreach($recent as $product)<div class="col">@include('partials.product-card')</div>@endforeach
            </div>
        </section>
    @endif

    @if($related->isNotEmpty())
        <section class="mt-5">
            <h2 class="sk-section-title mb-3">شاید اینا رو هم دوست داشته باشی</h2>
            <div class="row row-cols-2 row-cols-md-4 g-3">
                @foreach($related as $product)<div class="col">@include('partials.product-card')</div>@endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
  // Variant picker: update name, price, max quantity and photo
  document.querySelectorAll('.js-variant').forEach(r => r.addEventListener('change', () => {
    document.getElementById('variantName').textContent = r.dataset.name;
    document.getElementById('productPrice').textContent = Number(r.dataset.price).toLocaleString('fa-IR') + ' تومان';
    const qty = document.getElementById('qty');
    qty.max = r.dataset.stock;
    if (+qty.value > +r.dataset.stock) qty.value = r.dataset.stock;
    if (r.dataset.image) document.getElementById('mainImage').src = r.dataset.image;
  }));
  // Quantity stepper (respects min/max)
  document.querySelectorAll('.js-step').forEach(b => b.addEventListener('click', () => {
    const i = document.getElementById('qty');
    const v = Math.min(+i.max || Infinity, Math.max(+i.min || 1, (+i.value || 0) + +b.dataset.step));
    i.value = v;
  }));
  // Share: native share sheet on phones, copy link elsewhere
  document.querySelector('.js-share')?.addEventListener('click', async e => {
    const { title, url } = e.currentTarget.dataset;
    if (navigator.share) { try { await navigator.share({ title, url }); } catch {} return; }
    await navigator.clipboard?.writeText(url);
    e.currentTarget.innerHTML = '<i class="bi bi-check2 ms-1"></i>لینک کپی شد';
  });
  // Gallery: swap the main image when a thumbnail is chosen
  document.querySelectorAll('.gallery-thumbs button').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('mainImage').src = btn.dataset.src;
      document.querySelectorAll('.gallery-thumbs button').forEach(b => b.classList.toggle('active', b === btn));
    });
  });
</script>
@endpush
