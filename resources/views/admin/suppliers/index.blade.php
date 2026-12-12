@extends('layouts.admin')
@section('title', 'تأمین‌کنندگان')

@section('content')
<section class="a-card mb-4" aria-labelledby="supplier-create-title">
    <h2 class="h5" id="supplier-create-title">ثبت تأمین‌کننده</h2>
    <form method="POST" action="{{ route('admin.suppliers.store') }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-12 col-md-4"><label for="new-supplier-name" class="form-label">نام مجموعه</label><input id="new-supplier-name" name="name" class="form-control" required maxlength="150" value="{{ old('name') }}"></div>
        <div class="col-6 col-md-3"><label for="new-supplier-contact" class="form-label">نام رابط</label><input id="new-supplier-contact" name="contact_name" class="form-control"></div>
        <div class="col-6 col-md-3"><label for="new-supplier-mobile" class="form-label">موبایل</label><input id="new-supplier-mobile" name="mobile" class="form-control" dir="ltr" inputmode="tel"></div>
        <div class="col-12 col-md-2 d-grid"><button class="btn btn-primary">افزودن</button></div>
        <div class="col-12"><label for="new-supplier-email" class="form-label">ایمیل (اختیاری)</label><input id="new-supplier-email" name="email" type="email" class="form-control" dir="ltr"></div>
        @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
        @error('mobile')<div class="text-danger small">{{ $message }}</div>@enderror
    </form>
</section>

<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>مجموعه</th><th>رابط</th><th>موبایل</th><th>ایمیل</th><th>خریدها</th><th>وضعیت</th><th>عملیات</th></tr></thead>
            <tbody>
            @forelse($suppliers as $supplier)
                <tr>
                    <td><input form="supplier-{{ $supplier->id }}" name="name" class="form-control form-control-sm" required maxlength="150" value="{{ $supplier->name }}"></td>
                    <td><input form="supplier-{{ $supplier->id }}" name="contact_name" class="form-control form-control-sm" maxlength="100" value="{{ $supplier->contact_name }}"></td>
                    <td><input form="supplier-{{ $supplier->id }}" name="mobile" class="form-control form-control-sm" dir="ltr" value="{{ $supplier->mobile }}"></td>
                    <td><input form="supplier-{{ $supplier->id }}" name="email" type="email" class="form-control form-control-sm" dir="ltr" value="{{ $supplier->email }}"></td>
                    <td>{{ fa_num($supplier->purchase_orders_count) }}</td>
                    <td><label class="form-check"><input form="supplier-{{ $supplier->id }}" name="is_active" type="checkbox" value="1" class="form-check-input" @checked($supplier->is_active)><span class="form-check-label">فعال</span></label></td>
                    <td class="text-nowrap">
                        <form id="supplier-{{ $supplier->id }}" method="POST" action="{{ route('admin.suppliers.update', $supplier) }}">@csrf @method('PUT')
                            <input type="hidden" name="address" value="{{ $supplier->address }}"><input type="hidden" name="notes" value="{{ $supplier->notes }}">
                            <button class="btn btn-sm btn-primary">ذخیره</button>
                        </form>
                        @if($supplier->purchase_orders_count === 0)
                            <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" data-confirm="این تأمین‌کننده حذف شود؟" class="mt-1">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">حذف</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">تأمین‌کننده‌ای ثبت نشده است.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $suppliers->links() }}</div>
</div>
@endsection
