@extends('layouts.front')
@section('title', 'علاقه‌مندی‌ها | '.setting('site_name', 'سیکو'))

@section('content')
<div class="container py-4">
    <h1 class="mb-3">علاقه‌مندی‌های من</h1>
    @if($products->isEmpty())
        <div class="empty-state sk-card">
            <div class="emoji">💗</div>
            <p>هنوز چیزی به علاقه‌مندی‌ها اضافه نکرده‌ای. روی قلب هر محصول بزن تا اینجا بماند.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-sk">دیدن محصولات</a>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">
            @foreach($products as $product)<div class="col">@include('partials.product-card')</div>@endforeach
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
    @endif
</div>
@endsection
