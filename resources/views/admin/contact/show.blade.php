@extends('layouts.admin')
@section('title', 'پیام تماس')

@section('content')
<p><a href="{{ route('admin.contact.index') }}" class="small">بازگشت به پیام‌ها</a></p>
<article class="a-card mb-3">
    <div class="d-flex flex-wrap justify-content-between gap-2"><h2 class="h5">{{ $contactMessage->subject }}</h2><time class="small text-secondary">{{ jdate($contactMessage->created_at, 'yyyy/MM/dd HH:mm') }}</time></div>
    <p class="mb-1"><b>از:</b> {{ $contactMessage->name }}</p>
    @if($contactMessage->mobile)<p class="mb-1"><b>موبایل:</b> <a href="tel:{{ $contactMessage->mobile }}" dir="ltr">{{ $contactMessage->mobile }}</a></p>@endif
    @if($contactMessage->email)<p class="mb-3"><b>ایمیل:</b> <a href="mailto:{{ $contactMessage->email }}" dir="ltr">{{ $contactMessage->email }}</a></p>@endif
    <hr><p class="mb-0" style="white-space:pre-wrap">{{ $contactMessage->message }}</p>
</article>
<form method="POST" action="{{ route('admin.contact.update', $contactMessage) }}" class="a-card d-flex flex-wrap align-items-center gap-3">
    @csrf @method('PUT')<label for="contact-message-status" class="form-label mb-0">وضعیت پیام</label>
    <select id="contact-message-status" name="status" class="form-select w-auto"><option value="read" @selected($contactMessage->status === 'read')>دیده‌شده</option><option value="replied" @selected($contactMessage->status === 'replied')>پاسخ‌داده‌شده</option></select>
    @if($contactMessage->email)<a class="btn btn-outline-secondary" href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode('پاسخ سیکو: '.$contactMessage->subject) }}">پاسخ با ایمیل</a>@elseif($contactMessage->mobile)<a class="btn btn-outline-secondary" href="https://wa.me/98{{ ltrim($contactMessage->mobile, '0') }}" target="_blank" rel="noopener">پاسخ در واتساپ</a>@endif
    <button class="btn btn-primary">ذخیره</button>
</form>
@endsection
