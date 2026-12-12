@extends('layouts.admin')
@section('title', 'سفارش خرید جدید')

@section('content')
<a href="{{ route('admin.purchases.index') }}" class="small">بازگشت به سفارش‌های تأمین</a>
@if($suppliers->isEmpty())
    <div class="alert alert-warning mt-3">برای ثبت سفارش، ابتدا یک <a href="{{ route('admin.suppliers.index') }}">تأمین‌کننده فعال</a> اضافه کنید.</div>
@else
<form method="POST" action="{{ route('admin.purchases.store') }}" class="a-card mt-3">
    @csrf
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6"><label for="purchase-supplier" class="form-label">تأمین‌کننده</label><select id="purchase-supplier" name="supplier_id" class="form-select" required><option value="">انتخاب کنید</option>@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>@endforeach</select></div>
        <div class="col-12 col-md-3"><label for="purchase-date" class="form-label">تاریخ سفارش</label><input id="purchase-date" type="date" name="ordered_at" class="form-control" value="{{ old('ordered_at', today()->toDateString()) }}"></div>
        <div class="col-12"><label for="purchase-note" class="form-label">یادداشت (اختیاری)</label><textarea id="purchase-note" name="note" rows="2" class="form-control" maxlength="2000">{{ old('note') }}</textarea></div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <h2 class="h5 mb-0">اقلام سفارش</h2>
        <button id="add-purchase-item" type="button" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg"></i> افزودن کالا</button>
    </div>
    <p class="small text-secondary">موجودی فقط زمانی تغییر می‌کند که تعداد دریافت‌شده را در جزئیات سفارش ثبت کنید. بهای خرید برای گزارش ارزش سفارش نگهداری می‌شود.</p>
    <div id="purchase-items" class="vstack gap-3">
        <div class="row g-2 align-items-end purchase-item-row border-bottom pb-3">
            <div class="col-12 col-lg-5"><label class="form-label">محصول</label><select name="items[0][product_id]" class="form-select js-purchase-product" required><option value="">انتخاب محصول</option>@foreach($products as $product)<option value="{{ $product->id }}" data-has-variants="{{ $product->has_variants ? '1' : '0' }}">{{ $product->name }} ({{ $product->sku ?: 'بدون SKU' }})</option>@endforeach</select></div>
            <div class="col-12 col-lg-3"><label class="form-label">تنوع</label><select name="items[0][variant_id]" class="form-select js-purchase-variant" disabled><option value="">بدون تنوع</option>@foreach($products as $product)@foreach($product->variants as $variant)<option value="{{ $variant->id }}" data-product-id="{{ $product->id }}">{{ $product->name }} — {{ $variant->name }}</option>@endforeach @endforeach</select></div>
            <div class="col-6 col-lg-1"><label class="form-label">تعداد</label><input type="number" min="1" max="1000000" name="items[0][quantity]" class="form-control" required value="1"></div>
            <div class="col-6 col-lg-2"><label class="form-label">بهای واحد (تومان)</label><input type="number" min="0" max="100000000000" name="items[0][unit_cost]" class="form-control" required value="0"></div>
            <div class="col-12 col-lg-1 d-grid"><button type="button" class="btn btn-outline-danger js-remove-purchase-item" aria-label="حذف ردیف">حذف</button></div>
        </div>
    </div>
    @foreach($errors->all() as $error)<div class="text-danger small mt-2">{{ $error }}</div>@endforeach
    <button class="btn btn-primary mt-4">ثبت سفارش تأمین</button>
</form>

<template id="purchase-item-template">
    <div class="row g-2 align-items-end purchase-item-row border-bottom pb-3">
        <div class="col-12 col-lg-5"><label class="form-label">محصول</label><select name="items[__INDEX__][product_id]" class="form-select js-purchase-product" required><option value="">انتخاب محصول</option>@foreach($products as $product)<option value="{{ $product->id }}" data-has-variants="{{ $product->has_variants ? '1' : '0' }}">{{ $product->name }} ({{ $product->sku ?: 'بدون SKU' }})</option>@endforeach</select></div>
        <div class="col-12 col-lg-3"><label class="form-label">تنوع</label><select name="items[__INDEX__][variant_id]" class="form-select js-purchase-variant" disabled><option value="">بدون تنوع</option>@foreach($products as $product)@foreach($product->variants as $variant)<option value="{{ $variant->id }}" data-product-id="{{ $product->id }}">{{ $product->name }} — {{ $variant->name }}</option>@endforeach @endforeach</select></div>
        <div class="col-6 col-lg-1"><label class="form-label">تعداد</label><input type="number" min="1" max="1000000" name="items[__INDEX__][quantity]" class="form-control" required value="1"></div>
        <div class="col-6 col-lg-2"><label class="form-label">بهای واحد (تومان)</label><input type="number" min="0" max="100000000000" name="items[__INDEX__][unit_cost]" class="form-control" required value="0"></div>
        <div class="col-12 col-lg-1 d-grid"><button type="button" class="btn btn-outline-danger js-remove-purchase-item" aria-label="حذف ردیف">حذف</button></div>
    </div>
</template>
@endif
@endsection

@push('scripts')
<script>
(() => {
    const list = document.getElementById('purchase-items');
    const template = document.getElementById('purchase-item-template');
    if (!list || !template) return;
    let nextIndex = 1;

    const configureRow = row => {
        const product = row.querySelector('.js-purchase-product');
        const variant = row.querySelector('.js-purchase-variant');
        const updateVariants = () => {
            const selected = product.selectedOptions[0];
            const hasVariants = selected?.dataset.hasVariants === '1';
            variant.disabled = !hasVariants;
            variant.required = hasVariants;
            variant.value = '';
            Array.from(variant.options).forEach(option => {
                if (option.value) option.hidden = option.dataset.productId !== product.value;
            });
        };
        product.addEventListener('change', updateVariants);
        updateVariants();
    };

    configureRow(list.firstElementChild);
    document.getElementById('add-purchase-item').addEventListener('click', () => {
        const fragment = template.content.cloneNode(true);
        fragment.querySelectorAll('[name]').forEach(input => { input.name = input.name.replaceAll('__INDEX__', String(nextIndex)); });
        const row = fragment.querySelector('.purchase-item-row');
        list.append(fragment);
        configureRow(row);
        nextIndex++;
        row.querySelector('.js-purchase-product').focus();
    });

    list.addEventListener('click', event => {
        const button = event.target.closest('.js-remove-purchase-item');
        if (button && list.children.length > 1) button.closest('.purchase-item-row').remove();
    });
})();
</script>
@endpush
