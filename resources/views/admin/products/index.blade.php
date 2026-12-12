@extends('layouts.admin')
@section('title', 'محصولات')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form class="d-flex flex-wrap gap-2" method="GET">
        <label for="q" class="visually-hidden">جستجو</label>
        <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="نام یا کد محصول" style="max-width: 220px">
        <label for="cat" class="visually-hidden">دسته</label>
        <select id="cat" name="category" class="form-select" style="max-width: 180px">
            <option value="">همه‌ی دسته‌ها</option>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
        </select>
        <select name="stock" class="form-select" style="max-width: 160px" aria-label="موجودی">
            <option value="">همه‌ی موجودی‌ها</option>
            <option value="low" @selected(request('stock') === 'low')>رو به اتمام</option>
        </select>
        <button class="btn btn-light">فیلتر</button>
    </form>
    <a href="{{ route('admin.products.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> محصول جدید</a>
</div>

<div class="a-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th></th><th>نام</th><th>دسته</th><th>قیمت</th><th>قیمت همکار</th><th>موجودی</th><th>وضعیت</th><th></th></tr></thead>
            <tbody>
            @forelse($products as $p)
                <tr>
                    <td><img src="{{ $p->imageUrl() }}" alt="" class="thumb"></td>
                    <td class="fw-bold">{{ $p->name }} @if($p->is_featured)<i class="bi bi-star-fill text-warning" title="ویژه"></i>@endif
                        @if($p->sku)<div class="small text-secondary fw-normal" dir="ltr">{{ $p->sku }}</div>@endif</td>
                    <td>{{ $p->category?->name ?? '—' }}</td>
                    <td class="text-nowrap">{{ toman($p->retailPrice()) }}</td>
                    <td class="text-nowrap">{{ $p->wholesale_price ? toman($p->wholesale_price) : '—' }}</td>
                    <td><span class="badge {{ $p->stock > 5 ? 'text-bg-light' : ($p->stock ? 'text-bg-warning' : 'text-bg-danger') }}">{{ fa_num($p->stock) }}</span></td>
                    <td>{!! $p->is_active ? '<span class="badge text-bg-success">فعال</span>' : '<span class="badge text-bg-secondary">پیش‌نویس</span>' !!}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-light" aria-label="ویرایش {{ $p->name }}"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="d-inline" data-confirm="«{{ $p->name }}» برای همیشه حذف شود؟">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" aria-label="حذف {{ $p->name }}"><i class="bi bi-trash3"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-5">محصولی پیدا نشد. <a href="{{ route('admin.products.create') }}">اولین محصول را اضافه کنید</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
