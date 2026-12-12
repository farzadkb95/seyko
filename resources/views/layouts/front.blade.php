<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', setting('site_name', 'سیکو'))</title>
    <meta name="description" content="@yield('description', setting('tagline'))">
    {{-- For production in Iran, download these to /public so the site never depends on a CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fontsource/lalezar@5/index.css" rel="stylesheet">
    <link href="{{ asset('css/siko.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
<a class="visually-hidden-focusable position-absolute p-2 bg-white" href="#main">پرش به محتوا</a>

@if(setting('announcement'))
    <div class="sk-announce">{{ setting('announcement') }}</div>
@endif

<header @class(['sk-header sticky-top', 'sk-header-home' => request()->routeIs('home')])>
    <nav class="navbar navbar-expand-lg py-2" aria-label="منوی اصلی">
        <div class="container">
            <a class="navbar-brand sk-logo" href="{{ route('home') }}">
                <span class="sk-logo-mark" aria-hidden="true">S</span>{{ setting('site_name', 'سیکو') }}
            </a>

            <div class="d-flex align-items-center gap-2 order-lg-3">
                @auth<a href="{{ route('wishlist.index') }}" class="btn-icon d-none d-lg-inline-flex" aria-label="علاقه‌مندی‌ها"><i class="bi bi-heart"></i></a>@endauth
                <a href="{{ route('cart.index') }}" class="btn-icon position-relative d-none d-lg-inline-flex" aria-label="سبد خرید، {{ $cartCount }} کالا">
                    <i class="bi bi-bag-heart"></i>
                    <span class="cart-badge js-cart-count" @unless($cartCount) hidden @endunless>{{ fa_num($cartCount) }}</span>
                </a>
                @auth
                    <div class="dropdown d-none d-lg-block">
                        <button class="btn-icon" data-bs-toggle="dropdown" aria-expanded="false" aria-label="حساب کاربری"><i class="bi bi-person"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-muted-sk">{{ auth()->user()->name }}</span></li>
                            @if(auth()->user()->isAdmin())<li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">پنل مدیریت</a></li>@endif
                            <li><a class="dropdown-item" href="{{ route('account.index') }}">حساب من و سفارش‌ها</a></li>
                            <li><a class="dropdown-item" href="{{ route('wishlist.index') }}">علاقه‌مندی‌ها</a></li>
                            <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger">خروج</button></form></li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sk-outline btn-sm d-none d-lg-inline-block">ورود / ثبت‌نام</a>
                @endauth
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="باز کردن منو">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-lg-auto gap-lg-2">
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">خانه</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('shop.*')) active @endif" href="{{ route('shop.index') }}">همه‌ی محصولات</a></li>
                    @if($menuCategories->isNotEmpty())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">دسته‌بندی‌ها</a>
                            <ul class="dropdown-menu">
                                @foreach($menuCategories as $cat)
                                    <li><a class="dropdown-item" href="{{ route('shop.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="{{ auth()->check() ? route('account.index').'#wholesale' : route('register', ['wholesale' => 1]) }}">خرید عمده</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle @if(request()->routeIs('pages.*')) active @endif" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">درباره‌ی سیکو</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('pages.about') }}">درباره‌ی ما</a></li>
                            <li><a class="dropdown-item" href="{{ route('pages.contact') }}">تماس با ما</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="sk-search my-2 my-lg-0" action="{{ route('shop.index') }}" role="search">
                    <label for="q" class="visually-hidden">جستجوی محصول</label>
                    <input id="q" class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="دنبال چی می‌گردی؟"
                           autocomplete="off" aria-autocomplete="list" aria-controls="searchSuggest" data-suggest-url="{{ route('search.suggest') }}">
                    <div id="searchSuggest" class="sk-suggest" role="listbox" hidden></div>
                    <button type="submit" aria-label="جستجو"><i class="bi bi-search"></i></button>
                </form>
            </div>
        </div>
    </nav>
</header>

<main id="main">
    <div class="container">@include('partials.flash')</div>
    @yield('content')
</main>

<footer class="sk-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="sk-logo mb-2"><span class="sk-logo-mark" aria-hidden="true">S</span>{{ setting('site_name', 'سیکو') }}</div>
                <p class="text-muted-sk mb-0" style="max-width: 32rem">{{ setting('tagline') }}</p>
            </div>
            <div class="col-6 col-lg-3">
                <h2 class="h5">فروشگاه</h2>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('shop.index') }}">همه‌ی محصولات</a></li>
                    <li><a href="{{ route('register', ['wholesale' => 1]) }}">همکاری و خرید عمده</a></li>
                    <li><a href="{{ route('account.index') }}">پیگیری سفارش</a></li>
                    <li><a href="{{ route('pages.about') }}">درباره‌ی ما</a></li>
                    <li><a href="{{ route('pages.contact') }}">تماس با ما</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h2 class="h5">ارتباط با ما</h2>
                <ul class="list-unstyled mb-0 text-muted-sk">
                    @if(setting('phone'))<li><i class="bi bi-telephone ms-1"></i> <a href="tel:{{ setting('phone') }}" dir="ltr">{{ setting('phone') }}</a></li>@endif
                    @if(setting('instagram'))<li><i class="bi bi-instagram ms-1"></i> <a href="https://instagram.com/{{ ltrim(setting('instagram'), '@') }}" target="_blank" rel="noopener" dir="ltr">{{ setting('instagram') }}</a></li>@endif
                    @if(setting('address'))<li><i class="bi bi-geo-alt ms-1"></i> {{ setting('address') }}</li>@endif
                </ul>
                {{-- eNamad / Samandehi badge code goes here once issued --}}
            </div>
        </div>
        <p class="text-center small text-muted-sk mt-4 mb-0">© {{ jdate(now(), 'yyyy') }} {{ setting('site_name', 'سیکو') }}</p>
    </div>
</footer>

{{-- Mobile tab bar: thumb-reachable cart and account --}}
<nav class="sk-tabbar d-lg-none" aria-label="منوی پایین">
    <a href="{{ route('home') }}" class="@if(request()->routeIs('home')) active @endif"><i class="bi bi-house-heart"></i>خانه</a>
    <a href="{{ route('shop.index') }}" class="@if(request()->routeIs('shop.*')) active @endif"><i class="bi bi-grid"></i>محصولات</a>
    <a href="{{ route('cart.index') }}" class="@if(request()->routeIs('cart.*', 'checkout.*')) active @endif">
        <i class="bi bi-bag-heart"></i>سبد <span class="js-cart-count-tab">@if($cartCount)({{ fa_num($cartCount) }})@endif</span>
    </a>
    <a href="{{ route('account.index') }}" class="@if(request()->routeIs('account.*', 'login', 'register')) active @endif"><i class="bi bi-person"></i>حساب من</a>
</nav>

{{-- Floating support button (Telegram / WhatsApp from Admin › Settings) --}}
@if(setting('support_telegram') || setting('support_whatsapp'))
    <div class="sk-support">
        @if(setting('support_whatsapp'))
            <a href="https://wa.me/{{ preg_replace('/^0/', '98', setting('support_whatsapp')) }}" target="_blank" rel="noopener" class="sk-support-btn wa" aria-label="پشتیبانی در واتساپ"><i class="bi bi-whatsapp"></i></a>
        @endif
        @if(setting('support_telegram'))
            <a href="https://t.me/{{ ltrim(setting('support_telegram'), '@') }}" target="_blank" rel="noopener" class="sk-support-btn tg" aria-label="پشتیبانی در تلگرام"><i class="bi bi-telegram"></i></a>
        @endif
    </div>
@endif

@include('partials.live-chat')

{{-- Toast for AJAX messages --}}
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1090">
    <div id="skToast" class="toast sk-toast align-items-center border-0" role="status" aria-live="polite" aria-atomic="true">
        <div class="d-flex"><div class="toast-body"></div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="بستن"></button></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  const fa = n => String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);
  const toastEl = document.getElementById('skToast');
  const toast = (msg, ok = true) => {
    toastEl.querySelector('.toast-body').textContent = msg;
    toastEl.classList.toggle('is-error', !ok);
    bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2600 }).show();
  };

  // 1) Add to cart without leaving the page (forms keep working without JS)
  document.addEventListener('submit', async e => {
    const form = e.target.closest('.js-add-cart');
    if (!form) return;
    e.preventDefault();
    const btn = form.querySelector('button[type=submit], button:not([type])');
    btn?.setAttribute('disabled', '');
    try {
      const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json();
      if (!res.ok) return toast(data.message || 'خطایی رخ داد.', false);
      document.querySelectorAll('.js-cart-count').forEach(b => { b.textContent = fa(data.count); b.hidden = false; });
      document.querySelectorAll('.js-cart-count-tab').forEach(b => b.textContent = '(' + fa(data.count) + ')');
      toast(data.message);
    } catch { form.submit(); }          // network hiccup: fall back to a normal submit
    finally { btn?.removeAttribute('disabled'); }
  });

  // 2) Live search suggestions
  const input = document.getElementById('q'), box = document.getElementById('searchSuggest');
  if (input && box) {
    let timer, ctrl;
    const close = () => { box.hidden = true; box.innerHTML = ''; };
    input.addEventListener('input', () => {
      clearTimeout(timer);
      const q = input.value.trim();
      if (q.length < 2) return close();
      timer = setTimeout(async () => {
        ctrl?.abort(); ctrl = new AbortController();
        try {
          const res = await fetch(input.dataset.suggestUrl + '?q=' + encodeURIComponent(q), { signal: ctrl.signal, headers: { 'Accept': 'application/json' } });
          const items = await res.json();
          if (!items.length) { box.innerHTML = '<div class="sk-suggest-empty">چیزی پیدا نشد</div>'; box.hidden = false; return; }
          box.innerHTML = '';
          items.forEach(it => {
            const a = document.createElement('a');
            a.href = it.url; a.className = 'sk-suggest-item'; a.setAttribute('role', 'option');
            a.innerHTML = '<img alt="" loading="lazy"><span class="flex-grow-1"><b></b><small></small></span>';
            a.querySelector('img').src = it.image;
            a.querySelector('b').textContent = it.name;      // textContent: no HTML injection
            a.querySelector('small').textContent = it.price;
            box.appendChild(a);
          });
          box.hidden = false;
        } catch {}
      }, 250);
    });
    input.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
    document.addEventListener('click', e => { if (!e.target.closest('.sk-search')) close(); });
  }
})();
</script>
@stack('scripts')
</body>
</html>
