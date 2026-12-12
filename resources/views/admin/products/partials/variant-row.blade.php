{{-- One variant row (also used as the JS template with $i = "__i__") --}}
<div class="variant-row border rounded-3 p-2">
    @if(! empty($row['id']))<input type="hidden" name="variants[{{ $i }}][id]" value="{{ $row['id'] }}">@endif
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small mb-0" for="v-name-{{ $i }}">نام</label>
            <input id="v-name-{{ $i }}" name="variants[{{ $i }}][name]" class="form-control form-control-sm" value="{{ $row['name'] ?? '' }}" placeholder="صورتی / طرح خرگوش">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-0" for="v-color-{{ $i }}">رنگ</label>
            <input id="v-color-{{ $i }}" name="variants[{{ $i }}][color]" class="form-control form-control-sm" dir="ltr" value="{{ $row['color'] ?? '' }}" placeholder="#ff7eb3">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-0" for="v-stock-{{ $i }}">موجودی</label>
            <input id="v-stock-{{ $i }}" name="variants[{{ $i }}][stock]" class="form-control form-control-sm" inputmode="numeric" dir="ltr" value="{{ $row['stock'] ?? 0 }}">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-0" for="v-extra-{{ $i }}">مبلغ اضافه</label>
            <input id="v-extra-{{ $i }}" name="variants[{{ $i }}][extra_price]" class="form-control form-control-sm" inputmode="numeric" dir="ltr" value="{{ $row['extra_price'] ?? 0 }}">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small mb-0" for="v-sku-{{ $i }}">کد (SKU)</label>
            <input id="v-sku-{{ $i }}" name="variants[{{ $i }}][sku]" class="form-control form-control-sm" dir="ltr" value="{{ $row['sku'] ?? '' }}">
        </div>
        <div class="col-md-6 d-flex align-items-center gap-2">
            @if($image)<img src="{{ $image }}" alt="" class="thumb" style="width:36px;height:36px">@endif
            <label class="visually-hidden" for="v-img-{{ $i }}">تصویر تنوع</label>
            <input id="v-img-{{ $i }}" type="file" name="variants[{{ $i }}][image]" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm">
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-between">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" role="switch" name="variants[{{ $i }}][is_active]" value="1" id="v-act-{{ $i }}" @checked(! empty($row['is_active']))>
                <label class="form-check-label small" for="v-act-{{ $i }}">فعال</label>
            </div>
            <button type="button" class="btn btn-sm btn-light text-danger js-remove-row">حذف تنوع</button>
        </div>
    </div>
</div>
