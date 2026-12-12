@extends('layouts.admin')
@section('title', 'روش‌های ارسال')

@section('content')
<p class="text-secondary">نرخ استان‌ها روی مبلغ پایه اولویت دارد. در صورت رسیدن مبلغ کالاها به حد رایگان‌شدن ارسال، هزینه‌ی این روش صفر می‌شود.</p>
<section class="a-card mb-4">
    <h2 class="h5">افزودن روش ارسال</h2>
    <form method="POST" action="{{ route('admin.delivery.store') }}">
        @csrf
        <input type="hidden" name="sort" value="0">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4"><label for="new-delivery-name" class="form-label">عنوان روش</label><input id="new-delivery-name" name="name" class="form-control" required maxlength="100" placeholder="پست پیشتاز"></div>
            <div class="col-6 col-md-3"><label for="new-delivery-price" class="form-label">هزینه‌ی پایه (تومان)</label><input id="new-delivery-price" name="base_price" type="number" min="0" class="form-control" required value="0"></div>
            <div class="col-6 col-md-3"><label for="new-delivery-free" class="form-label">ارسال رایگان از مبلغ (اختیاری)</label><input id="new-delivery-free" name="free_over" type="number" min="0" class="form-control"></div>
            <div class="col-6 col-md-2"><label for="new-delivery-days" class="form-label">زمان تقریبی</label><input id="new-delivery-days" name="estimated_days" class="form-control" maxlength="60" placeholder="۲ تا ۴ روز"></div>
            <div class="col-6 col-md-2"><label class="form-check"><input name="is_active" type="checkbox" value="1" class="form-check-input" checked><span class="form-check-label">فعال</span></label></div>
        </div>
        <details class="mt-3">
            <summary class="small fw-semibold">تنظیم نرخ اختصاصی استان‌ها (اختیاری)</summary>
            <div class="row g-2 mt-1">
                @foreach(config('iran.provinces') as $province)<div class="col-6 col-md-4 col-xl-3"><label for="new-rate-{{ $loop->index }}" class="form-label small">{{ $province }}</label><input id="new-rate-{{ $loop->index }}" name="province_prices[{{ $province }}]" type="number" min="0" class="form-control form-control-sm" inputmode="numeric" placeholder="هزینه‌ی پایه"></div>@endforeach
            </div>
        </details>
        <button class="btn btn-primary mt-3">افزودن روش</button>
    </form>
</section>

<div class="vstack gap-3">
    @forelse($methods as $method)
        <section class="a-card">
            <form method="POST" action="{{ route('admin.delivery.update', $method) }}">
                @csrf @method('PUT')
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-4"><label for="delivery-name-{{ $method->id }}" class="form-label">عنوان روش</label><input id="delivery-name-{{ $method->id }}" name="name" class="form-control" required maxlength="100" value="{{ $method->name }}"></div>
                    <div class="col-6 col-md-3"><label for="delivery-price-{{ $method->id }}" class="form-label">هزینه‌ی پایه (تومان)</label><input id="delivery-price-{{ $method->id }}" name="base_price" type="number" min="0" class="form-control" required value="{{ $method->base_price }}"></div>
                    <div class="col-6 col-md-3"><label for="delivery-free-{{ $method->id }}" class="form-label">ارسال رایگان از مبلغ</label><input id="delivery-free-{{ $method->id }}" name="free_over" type="number" min="0" class="form-control" value="{{ $method->free_over }}"></div>
                    <div class="col-6 col-md-2"><label for="delivery-days-{{ $method->id }}" class="form-label">زمان تقریبی</label><input id="delivery-days-{{ $method->id }}" name="estimated_days" class="form-control" maxlength="60" value="{{ $method->estimated_days }}"></div>
                    <div class="col-6 col-md-2"><label for="delivery-sort-{{ $method->id }}" class="form-label">ترتیب</label><input id="delivery-sort-{{ $method->id }}" name="sort" type="number" min="0" class="form-control" value="{{ $method->sort }}"></div>
                    <div class="col-12 col-md-4"><label class="form-check"><input name="is_active" type="checkbox" value="1" class="form-check-input" @checked($method->is_active)><span class="form-check-label">این روش در checkout نمایش داده شود</span></label></div>
                </div>
                <details class="mt-3">
                    <summary class="small fw-semibold">نرخ اختصاصی استان‌ها</summary>
                    <div class="row g-2 mt-1">
                        @foreach(config('iran.provinces') as $province)<div class="col-6 col-md-4 col-xl-3"><label for="rate-{{ $method->id }}-{{ $loop->index }}" class="form-label small">{{ $province }}</label><input id="rate-{{ $method->id }}-{{ $loop->index }}" name="province_prices[{{ $province }}]" type="number" min="0" class="form-control form-control-sm" inputmode="numeric" value="{{ $method->province_prices[$province] ?? '' }}" placeholder="هزینه‌ی پایه"></div>@endforeach
                    </div>
                </details>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button class="btn btn-primary">ذخیره</button>
                    <button form="delete-delivery-{{ $method->id }}" class="btn btn-outline-danger" data-confirm="این روش ارسال حذف شود؟ سفارش‌های قبلی نام روش را نگه می‌دارند.">حذف</button>
                </div>
            </form>
            <form id="delete-delivery-{{ $method->id }}" method="POST" action="{{ route('admin.delivery.destroy', $method) }}">@csrf @method('DELETE')</form>
        </section>
    @empty
        <div class="a-card text-secondary">هنوز روش ارسال پویا تعریف نشده است. تا آن زمان فروشگاه از هزینه‌ی ارسال پیش‌فرض تنظیمات استفاده می‌کند.</div>
    @endforelse
</div>
@endsection
