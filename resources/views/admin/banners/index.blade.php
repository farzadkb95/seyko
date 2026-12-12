@extends('layouts.admin')
@section('title', 'بنرهای صفحه‌ی اول')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="a-card">
            <div class="a-card-head">{{ $banner->exists ? 'ویرایش بنر' : 'بنر جدید' }}</div>
            <form method="POST" enctype="multipart/form-data" class="p-3"
                  action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}">
                @csrf
                @if($banner->exists) @method('PUT') @endif
                <label for="image" class="form-label">تصویر @unless($banner->exists)<span class="text-danger">*</span>@endunless</label>
                @if($banner->exists)<img src="{{ $banner->url() }}" alt="" class="w-100 rounded-3 mb-2">@endif
                <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control" @unless($banner->exists) required @endunless>
                <div class="form-text mb-3">پیشنهاد: ۱۶۰۰×۶۰۰ پیکسل، حداکثر ۳ مگابایت.</div>
                <label for="title" class="form-label">عنوان (اختیاری)</label>
                <input id="title" name="title" class="form-control mb-3" value="{{ old('title', $banner->title) }}">
                <label for="subtitle" class="form-label">زیرعنوان (اختیاری)</label>
                <input id="subtitle" name="subtitle" class="form-control mb-3" value="{{ old('subtitle', $banner->subtitle) }}">
                <label for="link" class="form-label">لینک (اختیاری)</label>
                <input id="link" name="link" class="form-control mb-3" dir="ltr" value="{{ old('link', $banner->link) }}" placeholder="/shop?category=...">
                <label for="sort" class="form-label">ترتیب</label>
                <input id="sort" type="number" min="0" name="sort" class="form-control mb-3" value="{{ old('sort', $banner->sort ?? 0) }}">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active" @checked(old('is_active', $banner->is_active))>
                    <label class="form-check-label" for="is_active">نمایش در سایت</label>
                </div>
                <button class="btn btn-brand w-100">{{ $banner->exists ? 'ذخیره' : 'افزودن بنر' }}</button>
                @if($banner->exists)<a href="{{ route('admin.banners.index') }}" class="btn btn-link w-100 mt-1">انصراف</a>@endif
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3">
            @forelse($banners as $b)
                <div class="col-md-6">
                    <div class="a-card overflow-hidden">
                        <img src="{{ $b->url() }}" alt="" class="w-100" style="aspect-ratio: 16/6; object-fit: cover">
                        <div class="p-3 d-flex justify-content-between align-items-center gap-2">
                            <div class="text-truncate">
                                <b>{{ $b->title ?: 'بدون عنوان' }}</b>
                                <div class="small text-secondary">ترتیب {{ fa_num($b->sort) }} — {{ $b->is_active ? 'فعال' : 'مخفی' }}</div>
                            </div>
                            <div class="text-nowrap">
                                <a href="{{ route('admin.banners.edit', $b) }}" class="btn btn-sm btn-light" aria-label="ویرایش"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.banners.destroy', $b) }}" class="d-inline" data-confirm="این بنر حذف شود؟">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" aria-label="حذف"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="a-card p-5 text-center text-secondary">هنوز بنری نساخته‌اید. بدون بنر، صفحه‌ی اول با بخش استیکری شروع می‌شود.</div></div>
            @endforelse
        </div>
    </div>
</div>
@endsection
