@extends('layouts.front')
@section('title', 'سبد خرید | '.setting('site_name', 'سیکو'))

@section('content')
<div class="container py-4">
    <h1 class="mb-3">سبد خرید</h1>

    @if($items->isEmpty())
        <div class="empty-state sk-card">
            <div class="emoji">🛍️</div>
            <p>سبد خریدت هنوز خالیه.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-sk">دیدن محصولات</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="sk-card px-3">
                    @foreach($items as $i)
                        <div class="cart-row">
                            <img src="{{ $i->product->imageUrl() }}" alt="">
                            <div>
                                <a href="{{ route('shop.show', $i->product->slug) }}" class="fw-bold text-decoration-none">{{ $i->product->name }}</a>
                                @if($i->variant)<div class="small">{{ $i->variant->name }}</div>@endif
                                <div class="small text-muted-sk">{{ toman($i->price) }} @if($i->wholesale)<span class="tag-b2b">(قیمت همکار)</span>@endif</div>
                                @if($i->productQty < $i->min)<div class="small text-danger">حداقل {{ fa_num($i->min) }} عدد (جمع همه‌ی رنگ‌ها)</div>@endif
                                @if($i->nextTier)<div class="small tier-hint"><i class="bi bi-graph-down-arrow"></i> {{ fa_num($i->nextTier->min_qty - $i->productQty) }} عدد دیگر از این محصول → هر عدد {{ toman($i->nextTier->unit_price + ($i->variant?->extra_price ?? 0)) }}</div>@endif
                            </div>
                            <div class="cart-actions">
                                <form method="POST" action="{{ route('cart.update', $i->key) }}" class="d-flex align-items-center gap-1">
                                    @csrf @method('PATCH')
                                    <label class="visually-hidden" for="qty-{{ $i->key }}">تعداد {{ $i->product->name }}</label>
                                    <input id="qty-{{ $i->key }}" type="number" name="qty" value="{{ $i->qty }}" min="0" max="{{ $i->stock }}" class="form-control form-control-sm qty-input js-autosubmit">
                                    <noscript><button class="btn btn-sm btn-sk-outline">ثبت</button></noscript>
                                </form>
                                <span class="fw-bold d-md-none">{{ toman($i->total) }}</span>
                                <form method="POST" action="{{ route('cart.remove', $i->key) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-link text-danger p-0" aria-label="حذف {{ $i->product->name }}"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                            <div class="fw-bold d-none d-md-block">{{ toman($i->total) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sk-card p-3 p-lg-4 position-sticky" style="top: 90px">
                    @if($coupon && $totals['discount'] > 0)
                        <form method="POST" action="{{ route('cart.coupon.remove') }}" class="d-flex justify-content-between align-items-center mb-3 small">
                            @csrf @method('DELETE')
                            <span>کد <b>{{ $coupon->code }}</b> اعمال شد</span>
                            <button class="btn btn-link btn-sm text-danger p-0">حذف</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('cart.coupon.apply') }}" class="d-flex gap-2 mb-3">
                            @csrf
                            <label for="code" class="visually-hidden">کد تخفیف</label>
                            <input id="code" name="code" class="form-control" placeholder="کد تخفیف" dir="ltr">
                            <button class="btn btn-sk-outline">اعمال</button>
                        </form>
                    @endif

                    @if($freeShippingOver)
                        @php($pct = min(100, (int) floor($totals['subtotal'] * 100 / $freeShippingOver)))
                        <div class="ship-progress mb-3">
                            <div class="small mb-1">
                                @if($pct >= 100) 🎉 ارسالت رایگان شد!
                                @else فقط {{ toman($freeShippingOver - $totals['subtotal']) }} تا ارسال رایگان
                                @endif
                            </div>
                            <div class="progress" role="progressbar" aria-label="پیشرفت تا ارسال رایگان" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endif
                    <div class="sum-row"><span>جمع کالاها</span><span>{{ toman($totals['subtotal']) }}</span></div>
                    @if($totals['discount'])<div class="sum-row text-success"><span>تخفیف</span><span>−{{ toman($totals['discount']) }}</span></div>@endif
                    <div class="sum-row"><span>هزینه‌ی ارسال</span><span>{{ $totals['shipping'] ? toman($totals['shipping']) : 'رایگان' }}</span></div>
                    <hr>
                    <div class="sum-row fw-bold fs-5"><span>مبلغ قابل پرداخت</span><span>{{ toman($totals['total']) }}</span></div>
                    @php($earn = app(\App\Services\LoyaltyService::class)->pointsForAmount($totals['subtotal'] - $totals['discount']))
                    @if($earn)<div class="small club-hint mt-1"><i class="bi bi-gem"></i> با این خرید {{ fa_num($earn) }} امتیاز باشگاه می‌گیری</div>@endif

                    @foreach($problems as $p)<div class="alert alert-warning small py-2 mt-2 mb-0">{{ $p }}</div>@endforeach

                    <a href="{{ route('checkout.show') }}" class="btn btn-sk w-100 mt-3 @if($problems) disabled @endif" @if($problems) aria-disabled="true" @endif>ادامه و ثبت سفارش</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
  // Quantity changes save themselves — no extra "update" button needed
  document.querySelectorAll('.js-autosubmit').forEach(input => input.addEventListener('change', () => input.form.submit()));
</script>
@endpush
