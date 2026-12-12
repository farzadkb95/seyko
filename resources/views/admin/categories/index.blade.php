@extends('layouts.admin')
@section('title', 'دسته‌بندی‌ها')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="a-card">
            <div class="a-card-head">{{ $category->exists ? 'ویرایش «'.$category->name.'»' : 'دسته‌بندی جدید' }}</div>
            <form method="POST" enctype="multipart/form-data" class="p-3"
                  action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
                @csrf
                @if($category->exists) @method('PUT') @endif
                <label for="name" class="form-label">نام</label>
                <input id="name" name="name" class="form-control mb-3" required value="{{ old('name', $category->name) }}">
                <label for="parent_id" class="form-label">دسته‌ی والد</label>
                <select id="parent_id" name="parent_id" class="form-select mb-3">
                    <option value="">— بدون والد —</option>
                    @foreach($categories->whereNull('parent_id')->where('id', '!=', $category->id) as $c)
                        <option value="{{ $c->id }}" @selected(old('parent_id', $category->parent_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <label for="sort" class="form-label">ترتیب نمایش</label>
                <input id="sort" type="number" name="sort" min="0" class="form-control mb-3" value="{{ old('sort', $category->sort ?? 0) }}">
                <label for="image" class="form-label">تصویر (اختیاری)</label>
                @if($category->imageUrl())<img src="{{ $category->imageUrl() }}" alt="" class="thumb d-block mb-2">@endif
                <input id="image" type="file" name="image" accept="image/*" class="form-control mb-3">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active" @checked(old('is_active', $category->is_active))>
                    <label class="form-check-label" for="is_active">نمایش در سایت</label>
                </div>
                <button class="btn btn-brand w-100">{{ $category->exists ? 'ذخیره‌ی تغییرات' : 'افزودن دسته‌بندی' }}</button>
                @if($category->exists)<a href="{{ route('admin.categories.index') }}" class="btn btn-link w-100 mt-1">انصراف</a>@endif
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="a-card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>نام</th><th>والد</th><th>محصولات</th><th>وضعیت</th><th></th></tr></thead>
                    <tbody>
                    @forelse($categories as $c)
                        <tr>
                            <td class="fw-bold">{{ $c->name }}</td>
                            <td>{{ $c->parent?->name ?? '—' }}</td>
                            <td>{{ fa_num($c->products_count) }}</td>
                            <td>{!! $c->is_active ? '<span class="badge text-bg-success">فعال</span>' : '<span class="badge text-bg-secondary">مخفی</span>' !!}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-light" aria-label="ویرایش {{ $c->name }}"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline" data-confirm="دسته‌ی «{{ $c->name }}» حذف شود؟ محصولاتش بدون دسته می‌مانند.">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" aria-label="حذف {{ $c->name }}"><i class="bi bi-trash3"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">اولین دسته‌بندی را از فرم کنار بسازید.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
