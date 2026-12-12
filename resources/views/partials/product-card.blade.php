@php($u = auth()->user())
<article class="product-card">
    {{-- Wishlist heart: real toggle for members, login link for guests --}}
    @auth
        <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="wish-btn-wrap">
            @csrf
            @php($wished = in_array($product->id, $wishlistIds ?? []))
            <button class="wish-btn @if($wished) is-on @endif" aria-pressed="{{ $wished ? 'true' : 'false' }}"
                    aria-label="{{ $wished ? 'حذف از' : 'افزودن به' }} علاقه‌مندی‌ها: {{ $product->name }}">
                <i class="bi {{ $wished ? 'bi-heart-fill' : 'bi-heart' }}"></i>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="wish-btn wish-btn-wrap" aria-label="برای افزودن به علاقه‌مندی‌ها وارد شوید"><i class="bi bi-heart"></i></a>
    @endauth
    <a href="{{ route('shop.show', $product->slug) }}" class="product-thumb" tabindex="-1" aria-hidden="true">
        <img src="{{ $product->imageUrl() }}" alt="" loading="lazy">
        @if(! $product->inStock())
            <span class="badge-out">ناموجود</span>
        @elseif($product->hasDiscount() && ! $product->usesWholesalePrice($u))
            <span class="badge-sale">{{ fa_num($product->discountPercent()) }}٪ تخفیف</span>
        @endif
    </a>
    <h3 class="product-title"><a href="{{ route('shop.show', $product->slug) }}">{{ $product->name }}</a></h3>
    <div class="d-flex align-items-end justify-content-between gap-2 mt-auto">
        <div>
            @if($product->usesWholesalePrice($u))
                <div class="tag-b2b">قیمت همکار</div>
            @elseif($product->hasDiscount())
                <del class="price-old">{{ toman($product->price) }}</del>
            @endif
            <div class="price">{{ toman($product->priceFor($u)) }}</div>
        </div>
        @if($product->inStock() && $product->has_variants)
            {{-- needs a colour/design choice first --}}
            <a href="{{ route('shop.show', $product->slug) }}" class="btn-icon" aria-label="انتخاب رنگ یا طرح {{ $product->name }}"><i class="bi bi-palette"></i></a>
        @elseif($product->inStock())
            <form method="POST" action="{{ route('cart.add', $product) }}" class="js-add-cart">
                @csrf
                <input type="hidden" name="qty" value="{{ $product->minQtyFor($u) }}">
                <button class="btn-icon" aria-label="افزودن {{ $product->name }} به سبد"><i class="bi bi-plus-lg"></i></button>
            </form>
        @endif
    </div>
</article>
