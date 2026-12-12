@extends('layouts.admin')
@section('title', $product->exists ? 'ویرایش محصول' : 'محصول جدید')

@section('content')
<form method="POST" enctype="multipart/form-data"
      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8 d-flex flex-column gap-4">
            <div class="a-card p-3">
                <label for="name" class="form-label fw-bold">نام محصول</label>
                <input id="name" name="name" class="form-control mb-3" required value="{{ old('name', $product->name) }}">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="slug" class="form-label">نامک (آدرس صفحه)</label>
                        <input id="slug" name="slug" class="form-control" value="{{ old('slug', $product->slug) }}" placeholder="خالی بگذارید تا خودکار ساخته شود">
                    </div>
                    <div class="col-md-6">
                        <label for="sku" class="form-label">کد محصول (SKU)</label>
                        <input id="sku" name="sku" class="form-control" dir="ltr" value="{{ old('sku', $product->sku) }}">
                    </div>
                </div>
                <label for="category_id" class="form-label">دسته‌بندی</label>
                <select id="category_id" name="category_id" class="form-select mb-3">
                    <option value="">— بدون دسته —</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
                <label for="short_description" class="form-label">توضیح کوتاه</label>
                <textarea id="short_description" name="short_description" rows="2" class="form-control mb-3" maxlength="500">{{ old('short_description', $product->short_description) }}</textarea>
                <label for="description" class="form-label">توضیحات کامل</label>
                <textarea id="description" name="description" rows="8" class="form-control">{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Variants: colour / design with separate stock --}}
            @php($variantRows = old('variants', $product->variants->map(fn ($v) => $v->only(['id', 'name', 'color', 'sku', 'extra_price', 'stock', 'is_active']))->all()))
            <div class="a-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 fw-bold mb-0">تنوع‌ها (رنگ / طرح)</h2>
                    <button type="button" class="btn btn-sm btn-light" id="addVariant"><i class="bi bi-plus-lg"></i> افزودن تنوع</button>
                </div>
                <p class="small text-secondary">اگر تنوع تعریف کنید، مشتری باید یکی را انتخاب کند و موجودی محصول = جمع موجودی تنوع‌های فعال. «مبلغ اضافه» به قیمت محصول (خرده و عمده) اضافه می‌شود.</p>
                <div id="variantRows" class="d-flex flex-column gap-2">
                    @foreach($variantRows as $i => $row)
                        @include('admin.products.partials.variant-row', ['i' => $i, 'row' => $row, 'image' => $product->variants->firstWhere('id', $row['id'] ?? null)?->imageUrl()])
                    @endforeach
                </div>
                <template id="variantTpl">@include('admin.products.partials.variant-row', ['i' => '__i__', 'row' => ['is_active' => true], 'image' => null])</template>
            </div>

            <div class="a-card p-3">
                <h2 class="h6 fw-bold">سئو</h2>
                <label for="meta_title" class="form-label">عنوان صفحه</label>
                <input id="meta_title" name="meta_title" class="form-control mb-3" value="{{ old('meta_title', $product->meta_title) }}">
                <label for="meta_description" class="form-label">توضیح متا</label>
                <textarea id="meta_description" name="meta_description" rows="2" class="form-control" maxlength="300">{{ old('meta_description', $product->meta_description) }}</textarea>
            </div>
        </div>

        <div class="col-xl-4 d-flex flex-column gap-4">
            <div class="a-card p-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active" @checked(old('is_active', $product->is_active))>
                    <label class="form-check-label" for="is_active">نمایش در فروشگاه</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_featured" value="1" id="is_featured" @checked(old('is_featured', $product->is_featured))>
                    <label class="form-check-label" for="is_featured">نمایش در «محبوب‌های سیکو»</label>
                </div>
                <button class="btn btn-brand w-100 mt-3">{{ $product->exists ? 'ذخیره‌ی تغییرات' : 'ساخت محصول' }}</button>
                @if($product->exists && $product->is_active)
                    <a href="{{ route('shop.show', $product->slug) }}" target="_blank" class="btn btn-link w-100">مشاهده در سایت</a>
                @endif
            </div>

            <div class="a-card p-3">
                <h2 class="h6 fw-bold">قیمت‌گذاری (تومان)</h2>
                @foreach([
                    'price' => 'قیمت مصرف‌کننده',
                    'sale_price' => 'قیمت حراج (اختیاری)',
                    'wholesale_price' => 'قیمت همکار / عمده (اختیاری)',
                ] as $field => $label)
                    <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" class="form-control js-price" inputmode="numeric" dir="ltr"
                           value="{{ old($field, $product->$field) }}" @if($field === 'price') required @endif>
                    <div class="price-hint mb-2" data-for="{{ $field }}"></div>
                @endforeach
                <label for="min_wholesale_qty" class="form-label">حداقل تعداد سفارش عمده</label>
                <input id="min_wholesale_qty" name="min_wholesale_qty" class="form-control" inputmode="numeric" dir="ltr" required value="{{ old('min_wholesale_qty', $product->min_wholesale_qty) }}">
            </div>

            {{-- Tiered wholesale pricing --}}
            <div class="a-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 fw-bold mb-0">قیمت پلکانی همکاران</h2>
                    <button type="button" class="btn btn-sm btn-light" id="addTier"><i class="bi bi-plus-lg"></i> پله</button>
                </div>
                <p class="small text-secondary">فقط برای همکاران تأییدشده. از این تعداد به بالا (جمع همه‌ی رنگ‌ها)، قیمت هر عدد این می‌شود.</p>
                <div id="tierRows" class="d-flex flex-column gap-2">
                    @foreach(old('tiers', $product->priceTiers->map(fn ($t) => $t->only(['min_qty', 'unit_price']))->all()) as $i => $tier)
                        <div class="d-flex gap-2 align-items-center tier-row">
                            <input name="tiers[{{ $i }}][min_qty]" class="form-control form-control-sm" inputmode="numeric" dir="ltr" placeholder="از تعداد" value="{{ $tier['min_qty'] ?? '' }}" aria-label="حداقل تعداد">
                            <input name="tiers[{{ $i }}][unit_price]" class="form-control form-control-sm" inputmode="numeric" dir="ltr" placeholder="قیمت هر عدد" value="{{ $tier['unit_price'] ?? '' }}" aria-label="قیمت واحد">
                            <button type="button" class="btn btn-sm btn-light text-danger js-remove-row" aria-label="حذف پله">×</button>
                        </div>
                    @endforeach
                </div>
                <template id="tierTpl">
                    <div class="d-flex gap-2 align-items-center tier-row">
                        <input name="tiers[__i__][min_qty]" class="form-control form-control-sm" inputmode="numeric" dir="ltr" placeholder="از تعداد" aria-label="حداقل تعداد">
                        <input name="tiers[__i__][unit_price]" class="form-control form-control-sm" inputmode="numeric" dir="ltr" placeholder="قیمت هر عدد" aria-label="قیمت واحد">
                        <button type="button" class="btn btn-sm btn-light text-danger js-remove-row" aria-label="حذف پله">×</button>
                    </div>
                </template>
            </div>

            <div class="a-card p-3">
                <label for="stock" class="form-label fw-bold">موجودی انبار</label>
                <input id="stock" name="stock" class="form-control" inputmode="numeric" dir="ltr" required value="{{ old('stock', $product->stock) }}">
                @if($product->has_variants)<div class="form-text">این محصول تنوع دارد؛ موجودی خودکار از جمع تنوع‌ها محاسبه می‌شود.</div>@endif
            </div>

            <div class="a-card p-3">
                <label for="image" class="form-label fw-bold">تصویر اصلی</label>
                <img id="imagePreview" src="{{ $product->imageUrl() }}" alt="" class="w-100 rounded-3 mb-2" style="aspect-ratio:1;object-fit:cover">
                <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                <div class="form-text">JPG، PNG یا WEBP — حداکثر ۲ مگابایت، ترجیحاً مربعی.</div>

                <label for="gallery" class="form-label fw-bold mt-3">گالری تصاویر</label>
                @if($product->exists && $product->images->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @foreach($product->images as $img)
                            <div class="position-relative">
                                <img src="{{ $img->url() }}" alt="" class="thumb" style="width:64px;height:64px">
                                {{-- Button targets a form OUTSIDE this one (forms can't be nested) --}}
                                <button form="del-img-{{ $img->id }}" class="btn btn-sm btn-danger position-absolute top-0 start-0 p-0 px-1 lh-1" aria-label="حذف تصویر">×</button>
                            </div>
                        @endforeach
                    </div>
                @endif
                <input id="gallery" type="file" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp" class="form-control">
            </div>
        </div>
    </div>
</form>

@if($product->exists)
    @foreach($product->images as $img)
        <form id="del-img-{{ $img->id }}" method="POST" action="{{ route('admin.product-images.destroy', $img) }}" data-confirm="این تصویر حذف شود؟">
            @csrf @method('DELETE')
        </form>
    @endforeach
@endif
@endsection

@push('scripts')
<script>
  // Live "۱۲٬۵۰۰ تومان" hint under price fields (accepts Persian digits)
  const toEn = s => s.replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d)).replace(/[^\d]/g, '');
  document.querySelectorAll('.js-price').forEach(input => {
    const hint = document.querySelector(`.price-hint[data-for="${input.name}"]`);
    const render = () => { const n = toEn(input.value); hint.textContent = n ? Number(n).toLocaleString('fa-IR') + ' تومان' : ''; };
    input.addEventListener('input', render); render();
  });
  // Repeaters: add a variant / tier row from its <template>, remove with ×
  const addRow = (tplId, boxId) => {
    const html = document.getElementById(tplId).innerHTML.replaceAll('__i__', 'n' + Date.now());
    document.getElementById(boxId).insertAdjacentHTML('beforeend', html);
  };
  document.getElementById('addVariant').addEventListener('click', () => addRow('variantTpl', 'variantRows'));
  document.getElementById('addTier').addEventListener('click', () => addRow('tierTpl', 'tierRows'));
  document.addEventListener('click', e => {
    const btn = e.target.closest('.js-remove-row');
    if (btn) btn.closest('.variant-row, .tier-row').remove();
  });
  // Preview the main image before upload
  document.getElementById('image').addEventListener('change', e => {
    const f = e.target.files[0]; if (f) document.getElementById('imagePreview').src = URL.createObjectURL(f);
  });
</script>
@endpush
