@extends('layouts.front')
@section('title', 'ثبت سفارش | '.setting('site_name', 'سیکو'))

@section('content')
<div class="container py-4">
    <h1 class="mb-3">ثبت سفارش</h1>
    <form method="POST" action="{{ route('checkout.store') }}" class="row g-4">
        @csrf
        <div class="col-lg-8">
            <div class="sk-card p-3 p-lg-4">
                <h2 class="h4 mb-3">اطلاعات گیرنده</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="receiver_name" class="form-label">نام و نام خانوادگی</label>
                        <input id="receiver_name" name="receiver_name" class="form-control" required value="{{ old('receiver_name', $user->name) }}" autocomplete="name">
                    </div>
                    <div class="col-md-6">
                        <label for="receiver_mobile" class="form-label">موبایل گیرنده</label>
                        <input id="receiver_mobile" name="receiver_mobile" class="form-control" required inputmode="numeric" dir="ltr" value="{{ old('receiver_mobile', $user->mobile) }}" placeholder="09121234567" autocomplete="tel">
                    </div>
                    <div class="col-md-6">
                        <label for="province" class="form-label">استان</label>
                        <select id="province" name="province" class="form-select" required>
                            <option value="">انتخاب استان</option>
                            @foreach(config('iran.provinces') as $prov)
                                <option @selected(old('province', $user->province) === $prov)>{{ $prov }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="city" class="form-label">شهر</label>
                        <input id="city" name="city" class="form-control" required value="{{ old('city', $user->city) }}">
                    </div>
                    <div class="col-12">
                        <label for="address" class="form-label">نشانی کامل</label>
                        <textarea id="address" name="address" rows="2" class="form-control" required autocomplete="street-address">{{ old('address', $user->address) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="postal_code" class="form-label">کد پستی ۱۰ رقمی</label>
                        <input id="postal_code" name="postal_code" class="form-control" required inputmode="numeric" dir="ltr" value="{{ old('postal_code', $user->postal_code) }}" autocomplete="postal-code">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="save_address" value="1" id="save_address" checked>
                            <label class="form-check-label" for="save_address">این نشانی برای خریدهای بعدی ذخیره شود</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="note" class="form-label">توضیحات سفارش (اختیاری)</label>
                        <textarea id="note" name="note" rows="2" class="form-control">{{ old('note') }}</textarea>
                    </div>
                </div>

                @if($deliveryOptions->isNotEmpty())
                    <h2 class="h4 mt-4 mb-3">روش ارسال</h2>
                    <div class="vstack gap-2">
                        @foreach($deliveryOptions as $delivery)
                            <label class="form-check sk-card p-3 pe-5 pay-option">
                                <input class="form-check-input js-delivery" type="radio" name="delivery_method_id" value="{{ $delivery->id }}"
                                       data-base-price="{{ $delivery->base_price }}" data-free-over="{{ $delivery->free_over ?? 0 }}" data-rates='@json($delivery->province_prices ?? [])'
                                       @checked((string) old('delivery_method_id', $selectedDeliveryId) === (string) $delivery->id)>
                                <span class="form-check-label fw-bold">{{ $delivery->name }}</span>
                                <span class="small d-block text-muted-sk">{{ $delivery->estimated_days ?: 'زمان ارسال پس از آماده‌سازی اعلام می‌شود.' }} · <span class="js-delivery-cost" data-method-id="{{ $delivery->id }}"></span></span>
                            </label>
                        @endforeach
                    </div>
                    @error('delivery_method_id')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                @endif

                <h2 class="h4 mt-4 mb-3">روش پرداخت</h2>
                {{-- Online gateways come from Admin › Settings › Payment; the chosen one is sent as "gateway" --}}
                <input type="hidden" name="payment_method" id="payment_method" value="{{ old('payment_method', in_array('online', $methods) ? 'online' : 'transfer') }}">
                @foreach($gateways as $key => $gw)
                    <div class="form-check sk-card p-3 pe-5 mb-2 pay-option">
                        <input class="form-check-input js-pay" type="radio" name="gateway" id="gw-{{ $key }}" value="{{ $key }}" data-method="online"
                               @checked(old('payment_method', 'online') === 'online' && old('gateway', array_key_first($gateways)) === $key)>
                        <label class="form-check-label fw-bold" for="gw-{{ $key }}">پرداخت آنلاین — {{ $gw->label() }}</label>
                        <div class="small text-muted-sk">پرداخت با همه‌ی کارت‌های عضو شتاب</div>
                    </div>
                @endforeach
                @if(in_array('transfer', $methods))
                    <div class="form-check sk-card p-3 pe-5">
                        <input class="form-check-input js-pay" type="radio" name="gateway" id="pm-transfer" value="" data-method="transfer" @checked(old('payment_method') === 'transfer' || ! $gateways)>
                        <label class="form-check-label fw-bold" for="pm-transfer">واریز بانکی / کارت به کارت{{ $user->isWholesale() ? ' (ویژه‌ی همکاران)' : '' }}</label>
                        <div class="small text-muted-sk">اطلاعات حساب بعد از ثبت سفارش نمایش داده می‌شود.</div>
                    </div>
                @endif
                @if(! $methods)
                    <div class="alert alert-warning mb-0">در حال حاضر امکان پرداخت فعال نیست. لطفاً کمی بعد دوباره تلاش کنید.</div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sk-card p-3 p-lg-4 position-sticky" style="top: 90px">
                <h2 class="h5 mb-3">خلاصه‌ی سفارش</h2>
                @foreach($items as $i)
                    <div class="sum-row small"><span>{{ $i->product->name }}@if($i->variant) — {{ $i->variant->name }}@endif × {{ fa_num($i->qty) }}</span><span>{{ toman($i->total) }}</span></div>
                @endforeach
                <hr>
                @if($totals['discount'])<div class="sum-row text-success"><span>تخفیف</span><span>−{{ toman($totals['discount']) }}</span></div>@endif
                <div class="sum-row text-success" id="pointsRow" hidden><span>تخفیف امتیاز</span><span>−{{ toman($redeemable * $pointValue) }}</span></div>
                <div class="sum-row"><span>ارسال</span><span id="checkoutShipping">{{ $totals['shipping'] ? toman($totals['shipping']) : 'رایگان' }}</span></div>
                <div class="sum-row fw-bold fs-5"><span>جمع کل</span><span id="checkoutTotal" data-subtotal="{{ $totals['subtotal'] }}" data-discount="{{ $totals['discount'] }}" data-legacy-shipping="{{ $totals['shipping'] }}">{{ toman($totals['total']) }}</span></div>
                {{-- Customer club --}}
                @if($redeemable > 0)
                    <div class="form-check club-use mt-3">
                        <input class="form-check-input" type="checkbox" name="use_points" value="1" id="use_points" data-discount="{{ $redeemable * $pointValue }}" @checked(old('use_points'))>
                        <label class="form-check-label" for="use_points">استفاده از {{ fa_num($redeemable) }} امتیاز ({{ toman($redeemable * $pointValue) }} تخفیف)</label>
                    </div>
                @endif
                @if($willEarn)<div class="small club-hint mt-2"><i class="bi bi-gem"></i> بعد از پرداخت حدود {{ fa_num($willEarn) }} امتیاز می‌گیری</div>@endif
                <button class="btn btn-sk w-100 mt-3" @disabled(! $methods)>ثبت سفارش و پرداخت</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
  // Keep payment_method in sync with the chosen option (gateway radio or bank transfer)
  document.querySelectorAll('.js-pay').forEach(r => r.addEventListener('change', () => {
    document.getElementById('payment_method').value = r.dataset.method;
  }));
  // Delivery fee is recalculated in both the browser preview and server validation.
  const totalEl = document.getElementById('checkoutTotal');
  const provinceEl = document.getElementById('province');
  const shippingEl = document.getElementById('checkoutShipping');
  const money = n => Number(n).toLocaleString('fa-IR') + ' تومان';
  const shippingFor = radio => {
    if (!radio) return +totalEl.dataset.legacyShipping;
    const rates = JSON.parse(radio.dataset.rates || '{}');
    const subtotal = +totalEl.dataset.subtotal;
    if (+radio.dataset.freeOver > 0 && subtotal >= +radio.dataset.freeOver) return 0;
    return +(rates[provinceEl?.value] ?? radio.dataset.basePrice);
  };

  // Customer club and delivery selection: preview the exact server-side pricing rules.
  const usePoints = document.getElementById('use_points');
  const syncTotals = () => {
    const selected = document.querySelector('.js-delivery:checked');
    const shipping = shippingFor(selected);
    const pointsDiscount = usePoints?.checked ? +usePoints.dataset.discount : 0;
    const subtotal = +totalEl.dataset.subtotal;
    const discount = +totalEl.dataset.discount;
    totalEl.textContent = money(subtotal - discount + shipping - pointsDiscount);
    shippingEl.textContent = shipping ? money(shipping) : 'رایگان';
    if (usePoints) document.getElementById('pointsRow').hidden = !usePoints.checked;
    document.querySelectorAll('.js-delivery-cost').forEach(el => {
      const radio = document.querySelector(`.js-delivery[value="${el.dataset.methodId}"]`);
      const fee = shippingFor(radio);
      el.textContent = fee ? money(fee) : 'ارسال رایگان';
    });
  };
  usePoints?.addEventListener('change', syncTotals);
  document.querySelectorAll('.js-delivery').forEach(r => r.addEventListener('change', syncTotals));
  provinceEl?.addEventListener('change', syncTotals);
  syncTotals();
  const checked = document.querySelector('.js-pay:checked');
  if (checked) document.getElementById('payment_method').value = checked.dataset.method;
</script>
@endpush
