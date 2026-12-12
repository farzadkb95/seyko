@extends('layouts.admin')
@section('title', 'پیام‌های تماس')

@section('content')
<div class="a-card mb-3"><form method="GET" action="{{ route('admin.contact.index') }}" class="row g-2 align-items-end">
    <div class="col-8 col-md-4"><label for="contact-status" class="form-label">وضعیت</label><select id="contact-status" name="status" class="form-select"><option value="">همه</option>@foreach(['new' => 'جدید', 'read' => 'دیده‌شده', 'replied' => 'پاسخ‌داده‌شده'] as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select></div>
    <div class="col-4 col-md-2 d-grid"><button class="btn btn-primary">فیلتر</button></div>
</form></div>
<div class="a-card p-0 overflow-hidden"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>نام</th><th>موضوع</th><th>راه پاسخ</th><th>وضعیت</th><th>تاریخ</th><th></th></tr></thead>
    <tbody>
    @forelse($messages as $message)
        <tr><td>{{ $message->name }}</td><td>{{ $message->subject }}</td><td>@if($message->mobile)<span dir="ltr">{{ $message->mobile }}</span>@endif@if($message->mobile && $message->email)<br>@endif@if($message->email)<span dir="ltr">{{ $message->email }}</span>@endif</td>
            <td><span class="badge text-bg-{{ $message->status === 'new' ? 'warning' : ($message->status === 'replied' ? 'success' : 'secondary') }}">{{ ['new' => 'جدید', 'read' => 'دیده‌شده', 'replied' => 'پاسخ‌داده‌شده'][$message->status] }}</span></td>
            <td class="text-nowrap">{{ jdate($message->created_at, 'yyyy/MM/dd HH:mm') }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.contact.show', $message) }}">مشاهده</a></td></tr>
    @empty<tr><td colspan="6" class="text-center text-secondary py-4">پیامی ثبت نشده است.</td>@endforelse
    </tbody>
</table></div><div class="p-3">{{ $messages->links() }}</div></div>
@endsection
