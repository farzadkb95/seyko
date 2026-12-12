<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'پنل مدیریت') | {{ setting('site_name', 'سیکو') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fontsource/lalezar@5/index.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="admin-shell">
    {{-- offcanvas-lg: drawer on phones, fixed sidebar from lg up --}}
    <aside class="admin-sidebar offcanvas-lg offcanvas-start" id="adminSidebar" tabindex="-1" aria-label="منوی مدیریت">
        <div class="offcanvas-header d-lg-none">
            <span class="admin-brand"><span>✿</span>سیکو</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="بستن"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3 h-100">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand mb-4 d-none d-lg-flex"><span>✿</span>{{ setting('site_name', 'سیکو') }}</a>
            <nav class="nav flex-column gap-1 admin-nav">
                <a class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>داشبورد</a>
                <a class="nav-link @if(request()->routeIs('admin.orders.*')) active @endif" href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt"></i>سفارش‌ها
                    @if($pendingOrders)<span class="badge rounded-pill text-bg-warning">{{ fa_num($pendingOrders) }}</span>@endif</a>
                <a class="nav-link @if(request()->routeIs('admin.reports.*')) active @endif" href="{{ route('admin.reports.index') }}"><i class="bi bi-graph-up-arrow"></i>گزارش فروش</a>
                <a class="nav-link @if(request()->routeIs('admin.products.*')) active @endif" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i>محصولات</a>
                <a class="nav-link @if(request()->routeIs('admin.purchases.*')) active @endif" href="{{ route('admin.purchases.index') }}"><i class="bi bi-box-arrow-in-down"></i>سفارش‌های تأمین کالا</a>
                <a class="nav-link @if(request()->routeIs('admin.suppliers.*')) active @endif" href="{{ route('admin.suppliers.index') }}"><i class="bi bi-truck"></i>تأمین‌کنندگان</a>
                <a class="nav-link @if(request()->routeIs('admin.delivery.*')) active @endif" href="{{ route('admin.delivery.index') }}"><i class="bi bi-box-seam-fill"></i>روش‌های ارسال</a>
                <a class="nav-link @if(request()->routeIs('admin.categories.*')) active @endif" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags"></i>دسته‌بندی‌ها</a>
                <a class="nav-link @if(request()->routeIs('admin.users.*')) active @endif" href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i>مشتریان و همکاران
                    @if($pendingWholesale)<span class="badge rounded-pill text-bg-light">{{ fa_num($pendingWholesale) }}</span>@endif</a>
                <a class="nav-link @if(request()->routeIs('admin.banners.*')) active @endif" href="{{ route('admin.banners.index') }}"><i class="bi bi-images"></i>بنرهای صفحه‌ی اول</a>
                <a class="nav-link @if(request()->routeIs('admin.reviews.*')) active @endif" href="{{ route('admin.reviews.index') }}"><i class="bi bi-chat-heart"></i>نظرات
                    @if($pendingReviews)<span class="badge rounded-pill text-bg-light">{{ fa_num($pendingReviews) }}</span>@endif</a>
                <a class="nav-link @if(request()->routeIs('admin.coupons.*')) active @endif" href="{{ route('admin.coupons.index') }}"><i class="bi bi-ticket-perforated"></i>کدهای تخفیف</a>
                <a class="nav-link @if(request()->routeIs('admin.sms-logs.*')) active @endif" href="{{ route('admin.sms-logs.index') }}"><i class="bi bi-chat-dots"></i>گزارش پیامک‌ها</a>
                <a class="nav-link @if(request()->routeIs('admin.support.*')) active @endif" href="{{ route('admin.support.index') }}"><i class="bi bi-life-preserver"></i>تیکت‌های پشتیبانی</a>
                <a class="nav-link @if(request()->routeIs('admin.chat.*')) active @endif" href="{{ route('admin.chat.index') }}"><i class="bi bi-chat-square-text"></i>گفتگوهای آنلاین
                    @if($pendingChats)<span class="badge rounded-pill text-bg-danger">{{ fa_num($pendingChats) }}</span>@endif</a>
                <a class="nav-link @if(request()->routeIs('admin.contact.*')) active @endif" href="{{ route('admin.contact.index') }}"><i class="bi bi-envelope"></i>پیام‌های تماس
                    @if($newContactMessages)<span class="badge rounded-pill text-bg-warning">{{ fa_num($newContactMessages) }}</span>@endif</a>
                <a class="nav-link @if(request()->routeIs('admin.settings.*')) active @endif" href="{{ route('admin.settings.edit') }}"><i class="bi bi-gear"></i>تنظیمات فروشگاه</a>
            </nav>
            <div class="mt-auto pt-4 admin-nav">
                <a class="nav-link" href="{{ route('home') }}" target="_blank"><i class="bi bi-shop"></i>مشاهده‌ی سایت</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link border-0 bg-transparent w-100"><i class="bi bi-box-arrow-left"></i>خروج</button></form>
            </div>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="باز کردن منو"><i class="bi bi-list"></i></button>
            <h1 class="h5 mb-0 flex-grow-1">@yield('title', 'داشبورد')</h1>
            <span class="small text-secondary d-none d-sm-inline">{{ auth()->user()->name }}</span>
        </header>
        <main class="p-3 p-lg-4">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Confirm before any destructive form (data-confirm="...")
  document.addEventListener('submit', e => {
    const msg = e.target.dataset.confirm;
    if (msg && !confirm(msg)) e.preventDefault();
  });
</script>
@stack('scripts')
</body>
</html>
