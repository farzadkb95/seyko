@extends('layouts.admin')
@section('title', 'نظرات')

@section('content')
<ul class="nav nav-pills gap-1 mb-3">
    <li class="nav-item"><a class="nav-link @unless(request('status')) active @endunless" href="{{ route('admin.reviews.index') }}">همه</a></li>
    <li class="nav-item"><a class="nav-link @if(request('status') === 'pending') active @endif" href="{{ route('admin.reviews.index', ['status' => 'pending']) }}">منتظر تأیید</a></li>
    <li class="nav-item"><a class="nav-link @if(request('status') === 'approved') active @endif" href="{{ route('admin.reviews.index', ['status' => 'approved']) }}">منتشرشده</a></li>
</ul>

<div class="a-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>محصول</th><th>کاربر</th><th>امتیاز</th><th>متن</th><th>تاریخ</th><th></th></tr></thead>
            <tbody>
            @forelse($reviews as $r)
                <tr class="@unless($r->is_approved) table-warning @endunless">
                    <td>@if($r->product)<a href="{{ route('shop.show', $r->product->slug) }}" target="_blank">{{ $r->product->name }}</a>@else — @endif</td>
                    <td>{{ $r->user?->name }}<div class="small text-secondary" dir="ltr">{{ $r->user?->mobile }}</div></td>
                    <td class="text-warning text-nowrap">{{ str_repeat('★', $r->rating) }}<span class="text-secondary">{{ str_repeat('☆', 5 - $r->rating) }}</span></td>
                    <td style="min-width: 220px">{{ $r->body ?: '—' }}</td>
                    <td class="text-nowrap">{{ jdate($r->created_at) }}</td>
                    <td class="text-nowrap">
                        <form method="POST" action="{{ route('admin.reviews.update', $r) }}" class="d-inline">@csrf @method('PATCH')
                            <button class="btn btn-sm {{ $r->is_approved ? 'btn-light' : 'btn-success' }}">{{ $r->is_approved ? 'مخفی کردن' : 'تأیید و انتشار' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" class="d-inline" data-confirm="این نظر حذف شود؟">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" aria-label="حذف نظر"><i class="bi bi-trash3"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-5">نظری وجود ندارد.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $reviews->links() }}</div>
@endsection
