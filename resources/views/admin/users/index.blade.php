@extends('layouts.admin')
@section('title', 'مشتریان و همکاران')

@section('content')
<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    <input name="q" value="{{ request('q') }}" class="form-control" style="max-width: 260px" placeholder="نام، موبایل یا فروشگاه" aria-label="جستجو">
    <select name="wholesale" class="form-select" style="max-width: 200px" aria-label="نوع حساب">
        <option value="">همه‌ی حساب‌ها</option>
        @foreach(\App\Models\User::WHOLESALE_LABELS as $k => $l)<option value="{{ $k }}" @selected(request('wholesale') === $k)>{{ $l }}</option>@endforeach
    </select>
    <button class="btn btn-light">فیلتر</button>
</form>

<div class="a-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>نام</th><th>موبایل</th><th>فروشگاه / شرکت</th><th>سفارش‌ها</th><th>امتیاز</th><th>عضویت</th><th>نوع حساب</th><th></th></tr></thead>
            <tbody>
            @forelse($users as $u)
                <tr class="@if($u->wholesale_status === 'pending') table-warning @endif">
                    <td class="fw-bold">{{ $u->name }}</td>
                    <td dir="ltr" class="text-end">{{ $u->mobile }}</td>
                    <td>{{ $u->company_name ?? '—' }}@if($u->national_id)<div class="small text-secondary" dir="ltr">{{ $u->national_id }}</div>@endif</td>
                    <td>{{ fa_num($u->orders_count) }}</td>
                    <td class="text-nowrap">
                        <b>{{ fa_num(number_format($u->points)) }}</b>
                        <details class="d-inline-block">
                            <summary class="small text-primary" style="cursor:pointer">تغییر</summary>
                            <form method="POST" action="{{ route('admin.users.points', $u) }}" class="d-flex gap-1 mt-1">
                                @csrf @method('PATCH')
                                <input name="points" class="form-control form-control-sm" style="width:80px" dir="ltr" placeholder="+50 / -20" required aria-label="تغییر امتیاز">
                                <input name="note" class="form-control form-control-sm" style="width:120px" placeholder="توضیح" aria-label="توضیح">
                                <button class="btn btn-sm btn-brand">ثبت</button>
                            </form>
                        </details>
                    </td>
                    <td>{{ jdate($u->created_at) }}</td>
                    <td>{{ \App\Models\User::WHOLESALE_LABELS[$u->wholesale_status] }}</td>
                    <td class="text-nowrap">
                        @if($u->wholesale_status !== 'approved')
                            <form method="POST" action="{{ route('admin.users.wholesale', $u) }}" class="d-inline">
                                @csrf @method('PATCH')<input type="hidden" name="status" value="approved">
                                <button class="btn btn-sm btn-success">تأیید همکاری</button>
                            </form>
                        @endif
                        @if($u->wholesale_status === 'pending')
                            <form method="POST" action="{{ route('admin.users.wholesale', $u) }}" class="d-inline">
                                @csrf @method('PATCH')<input type="hidden" name="status" value="rejected">
                                <button class="btn btn-sm btn-light text-danger">رد</button>
                            </form>
                        @elseif($u->wholesale_status === 'approved')
                            <form method="POST" action="{{ route('admin.users.wholesale', $u) }}" class="d-inline" data-confirm="دسترسی همکاری «{{ $u->name }}» لغو شود؟">
                                @csrf @method('PATCH')<input type="hidden" name="status" value="none">
                                <button class="btn btn-sm btn-light">لغو همکاری</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-5">مشتری‌ای پیدا نشد.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
