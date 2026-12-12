@extends('layouts.front')
@section('title', ($current?->name ?? 'همه‌ی محصولات').' | '.setting('site_name', 'سیکو'))

@section('content')
<div class="container py-4">
    <h1 class="mb-3">{{ $current?->name ?? (request('q') ? 'نتیجه‌ی جستجو برای «'.request('q').'»' : 'همه‌ی محصولات') }}</h1>

    <div class="row g-4">
        <aside class="col-lg-3">
            <button class="btn btn-sk-outline w-100 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#filters" aria-expanded="false" aria-controls="filters">
                <i class="bi bi-sliders ms-1"></i> فیلتر و مرتب‌سازی
            </button>
            <div class="collapse d-lg-block mt-2 mt-lg-0" id="filters">
                <div class="sk-card p-3">
                    <h2 class="h5">دسته‌بندی</h2>
                    <ul class="list-unstyled mb-3">
                        <li><a href="{{ route('shop.index', request()->except('category', 'page')) }}" class="@unless($current) fw-bold text-decoration-none @endunless">همه</a></li>
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}"
                                   class="@if($current?->id === $cat->id) fw-bold text-decoration-none @endif">{{ $cat->name }}</a>
                                @if($cat->children->isNotEmpty())
                                    <ul class="list-unstyled pe-3 small">
                                        @foreach($cat->children as $child)
                                            <li><a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $child->slug])) }}" class="@if($current?->id === $child->id) fw-bold @endif">{{ $child->name }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>

                    <form method="GET" action="{{ route('shop.index') }}">
                        @if($current)<input type="hidden" name="category" value="{{ $current->slug }}">@endif
                        <label for="f-q" class="form-label fw-bold">جستجو</label>
                        <input id="f-q" name="q" value="{{ request('q') }}" class="form-control mb-3">
                        <label for="f-sort" class="form-label fw-bold">مرتب‌سازی</label>
                        <select id="f-sort" name="sort" class="form-select mb-3">
                            <option value="">جدیدترین</option>
                            <option value="cheap" @selected(request('sort') === 'cheap')>ارزان‌ترین</option>
                            <option value="expensive" @selected(request('sort') === 'expensive')>گران‌ترین</option>
                        </select>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="f-av" name="available" value="1" @checked(request()->boolean('available'))>
                            <label class="form-check-label" for="f-av">فقط کالاهای موجود</label>
                        </div>
                        <button class="btn btn-sk w-100">اعمال فیلتر</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="col-lg-9">
            @if($products->isEmpty())
                <div class="empty-state sk-card">
                    <div class="emoji">🔍</div>
                    <p>محصولی با این فیلترها پیدا نشد.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-sk-outline">پاک کردن فیلترها</a>
                </div>
            @else
                <p class="text-muted-sk small">{{ fa_num($products->total()) }} محصول</p>
                <div class="row row-cols-2 row-cols-md-3 g-3 g-lg-4">
                    @foreach($products as $product)<div class="col">@include('partials.product-card')</div>@endforeach
                </div>
                <div class="mt-4">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
