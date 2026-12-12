<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LiveChatController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StockAlertController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/* ---------- Storefront ---------- */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');
Route::get('/chat/messages', [LiveChatController::class, 'poll'])->name('chat.messages')->middleware('throttle:60,1');
Route::post('/chat/start', [LiveChatController::class, 'start'])->name('chat.start')->middleware('throttle:5,1');
Route::post('/chat/message', [LiveChatController::class, 'send'])->name('chat.send')->middleware('throttle:20,1');
Route::post('/chat/close', [LiveChatController::class, 'close'])->name('chat.close')->middleware('throttle:10,1');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::post('/product/{product}/notify', [StockAlertController::class, 'store'])->name('stock-alert.store')->middleware('throttle:5,1');
Route::get('/search/suggest', [SearchController::class, 'suggest'])->name('search.suggest')->middleware('throttle:60,1');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::prefix('cart')->name('cart.')->controller(CartController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/coupon', 'applyCoupon')->name('coupon.apply');
    Route::delete('/coupon', 'removeCoupon')->name('coupon.remove');
    Route::post('/add/{product}', 'add')->name('add')->whereNumber('product');
    // {product} is a cart line key: "12" (old carts) or "12-5" (product 12, variant 5)
    Route::patch('/{product}', 'update')->name('update')->where('product', '[0-9]+(-[0-9]+)?');
    Route::delete('/{product}', 'remove')->name('remove')->where('product', '[0-9]+(-[0-9]+)?');
});

/* ---------- Auth (mobile + password) ---------- */
Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->middleware('throttle:6,1');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->middleware('throttle:6,1');
});

/* ---------- SMS one-time code login (IPPanel) ---------- */
Route::middleware('guest')->prefix('otp')->name('otp.')->controller(OtpController::class)->group(function () {
    Route::post('/send', 'send')->name('send')->middleware('throttle:3,1');
    Route::get('/verify', 'form')->name('form');
    Route::post('/verify', 'verify')->name('verify')->middleware('throttle:10,1');
});

// Banks return here (GET) — no auth: the session may have expired at the bank.
// /payment/callback still works for Zarinpal; /payment/callback/zibal for Zibal.
Route::get('/payment/callback/{gateway?}', [PaymentController::class, 'callback'])->name('payment.callback')->whereIn('gateway', ['zarinpal', 'zibal']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/cart/restore/{cart}', [CartController::class, 'restore'])->name('cart.restore')->middleware('signed');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/payment/{order}', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/product/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store')->middleware('throttle:5,1');

    Route::prefix('account')->name('account.')->controller(AccountController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('/profile', 'updateProfile')->name('profile');
        Route::post('/wholesale', 'requestWholesale')->name('wholesale');
        Route::get('/orders/{order:number}', 'showOrder')->name('orders.show');
        Route::get('/club', 'club')->name('club');
    });

    Route::prefix('account/support')->name('account.support.')->controller(SupportTicketController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store')->middleware('throttle:10,1');
        Route::get('/{ticket:number}', 'show')->name('show');
        Route::post('/{ticket:number}/reply', 'reply')->name('reply')->middleware('throttle:10,1');
    });
});

/* ---------- Admin panel ---------- */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export', [Admin\ReportController::class, 'export'])->name('reports.export');
    Route::resource('categories', Admin\CategoryController::class)->except(['show', 'create']);
    Route::resource('products', Admin\ProductController::class)->except('show');
    Route::resource('suppliers', Admin\SupplierController::class)->except(['show', 'create', 'edit']);
    Route::resource('delivery', Admin\DeliveryMethodController::class)->except(['show', 'create', 'edit']);
    Route::get('purchases', [Admin\PurchaseOrderController::class, 'index'])->name('purchases.index');
    Route::get('purchases/create', [Admin\PurchaseOrderController::class, 'create'])->name('purchases.create');
    Route::post('purchases', [Admin\PurchaseOrderController::class, 'store'])->name('purchases.store');
    Route::get('purchases/{purchaseOrder}', [Admin\PurchaseOrderController::class, 'show'])->name('purchases.show');
    Route::post('purchases/{purchaseOrder}/receive', [Admin\PurchaseOrderController::class, 'receive'])->name('purchases.receive');
    Route::post('purchases/{purchaseOrder}/cancel', [Admin\PurchaseOrderController::class, 'cancel'])->name('purchases.cancel');
    Route::delete('product-images/{image}', [Admin\ProductController::class, 'destroyImage'])->name('product-images.destroy');

    Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
    Route::get('orders/{order}/invoice', [Admin\OrderController::class, 'invoice'])->name('orders.invoice');

    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/wholesale', [Admin\UserController::class, 'wholesale'])->name('users.wholesale');
    Route::patch('users/{user}/points', [Admin\UserController::class, 'points'])->name('users.points');

    Route::resource('coupons', Admin\CouponController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    Route::post('settings/sms-test', [Admin\SettingController::class, 'testSms'])->name('settings.sms-test');

    Route::get('reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}', [Admin\ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::resource('banners', Admin\BannerController::class)->except(['show', 'create']);
    Route::get('sms-logs', [Admin\SmsLogController::class, 'index'])->name('sms-logs.index');
    Route::get('support-tickets', [Admin\SupportTicketController::class, 'index'])->name('support.index');
    Route::get('support-tickets/{ticket}', [Admin\SupportTicketController::class, 'show'])->name('support.show');
    Route::put('support-tickets/{ticket}', [Admin\SupportTicketController::class, 'update'])->name('support.update');
    Route::get('contact-messages', [Admin\ContactMessageController::class, 'index'])->name('contact.index');
    Route::get('contact-messages/{contactMessage}', [Admin\ContactMessageController::class, 'show'])->name('contact.show');
    Route::put('contact-messages/{contactMessage}', [Admin\ContactMessageController::class, 'update'])->name('contact.update');
    Route::get('chats', [Admin\LiveChatController::class, 'index'])->name('chat.index');
    Route::get('chats/{conversation}', [Admin\LiveChatController::class, 'show'])->name('chat.show');
    Route::get('chats/{conversation}/messages', [Admin\LiveChatController::class, 'messages'])->name('chat.messages');
    Route::put('chats/{conversation}', [Admin\LiveChatController::class, 'reply'])->name('chat.reply');
});
