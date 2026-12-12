@extends('layouts.admin')
@section('title', 'گفتگوهای آنلاین')

@section('content')
<div class="a-card mb-3"><form method="GET" class="row g-2 align-items-end">
    <div class="col-8 col-md-4"><label for="chat-status-filter" class="form-label">وضعیت گفتگو</label><select id="chat-status-filter" name="status" class="form-select"><option value="open" @selected(request('status', 'open') === 'open')>باز</option><option value="closed" @selected(request('status') === 'closed')>بسته</option></select></div>
    <div class="col-4 col-md-2 d-grid"><button class="btn btn-primary">فیلتر</button></div>
</form></div>
<div class="a-card p-0 overflow-hidden"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>مخاطب</th><th>موبایل</th><th>آخرین پیام</th><th>وضعیت</th><th></th></tr></thead>
    <tbody>
    @forelse($conversations as $conversation)
        <tr><td>{{ $conversation->visitor_name }}@if($conversation->unread_count)<span class="badge text-bg-danger ms-2">{{ fa_num($conversation->unread_count) }} جدید</span>@endif</td>
            <td dir="ltr">{{ $conversation->visitor_mobile ?: '—' }}</td><td class="text-nowrap">{{ jdate($conversation->last_message_at ?? $conversation->created_at, 'yyyy/MM/dd HH:mm') }}</td>
            <td><span class="badge text-bg-{{ $conversation->status === 'open' ? 'success' : 'secondary' }}">{{ $conversation->status === 'open' ? 'باز' : 'بسته' }}</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.chat.show', $conversation) }}">باز کردن گفتگو</a></td></tr>
    @empty<tr><td colspan="5" class="text-center text-secondary py-4">گفتگویی در این فهرست نیست.</td>@endforelse
    </tbody>
</table></div><div class="p-3">{{ $conversations->links() }}</div></div>
@endsection
