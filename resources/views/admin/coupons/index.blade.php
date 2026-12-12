@extends('layouts.admin')
@section('title', 'کدهای تخفیف')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="a-card">
            <div class="a-card-head">کد تخفیف جدید</div>
            <form method="POST" action="{{ route('admin.coupons.store') }}" class="p-3">
                @csrf
                <label for="code" class="form-label">کد</label>
                <input id="code" name="code" class="form-control mb-3" dir="ltr" required value="{{ old('code') }}" placeholder="SIKO20">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="type" class="form-label">نوع</label>
                        <select id="type" name="type" class="form-select">
                            <option value="percent" @selected(old('type') === 'percent')>درصدی</option>
                            <option value="fixed" @selected(old('type') === 'fixed')>مبلغ ثابت (تومان)</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="value" class="form-label">مقدار</label>
                        <input id="value" name="value" class="form-control" inputmode="numeric" dir="ltr" required value="{{ old('value') }}">
                    </div>
                </div>
                <label for="min_total" class="form-label">حداقل مبلغ سبد (تومان)</label>
                <input id="min_total" name="min_total" class="form-control mb-3" inputmode="numeric" dir="ltr" value="{{ old('min_total') }}">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="max_uses" class="form-label">سقف استفاده</label>
                        <input id="max_uses" type="number" min="1" name="max_uses" class="form-control" value="{{ old('max_uses') }}" placeholder="نامحدود">
                    </div>
                    <div class="col-6">
                        <label for="days" class="form-label">اعتبار (روز)</label>
                        <input id="days" type="number" min="1" max="365" name="days" class="form-control" value="{{ old('days') }}" placeholder="همیشگی">
                    </div>
                </div>
                <button class="btn btn-brand w-100">ساخت کد تخفیف</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="a-card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>کد</th><th>تخفیف</th><th>حداقل سبد</th><th>استفاده</th><th>انقضا</th><th>وضعیت</th><th></th></tr></thead>
                    <tbody>
                    @forelse($coupons as $c)
                        <tr>
                            <td dir="ltr" class="text-end fw-bold">{{ $c->code }}</td>
                            <td>{{ $c->label() }}</td>
                            <td>{{ $c->min_total ? toman($c->min_total) : '—' }}</td>
                            <td>{{ fa_num($c->used) }}{{ $c->max_uses ? ' از '.fa_num($c->max_uses) : '' }}</td>
                            <td>{{ $c->expires_at ? jdate($c->expires_at) : 'همیشگی' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.coupons.update', $c) }}">@csrf @method('PUT')
                                    <button class="btn btn-sm {{ $c->is_active ? 'btn-success' : 'btn-light' }}">{{ $c->is_active ? 'فعال' : 'غیرفعال' }}</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.coupons.destroy', $c) }}" data-confirm="کد {{ $c->code }} حذف شود؟">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" aria-label="حذف {{ $c->code }}"><i class="bi bi-trash3"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-5">هنوز کد تخفیفی نساخته‌اید.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $coupons->links() }}</div>
    </div>
</div>
@endsection
