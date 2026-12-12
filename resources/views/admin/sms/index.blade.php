@extends('layouts.admin')
@section('title', 'گزارش پیامک‌ها')

@section('content')
<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    <input name="q" value="{{ request('q') }}" class="form-control" style="max-width: 220px" placeholder="شماره موبایل" aria-label="جستجوی موبایل">
    <select name="status" class="form-select" style="max-width: 160px" aria-label="وضعیت">
        <option value="">همه</option>
        <option value="sent" @selected(request('status') === 'sent')>ارسال‌شده</option>
        <option value="failed" @selected(request('status') === 'failed')>ناموفق</option>
    </select>
    <button class="btn btn-light">فیلتر</button>
    <a href="{{ route('admin.settings.edit') }}" class="btn btn-link ms-auto">تنظیمات پیامک</a>
</form>

<div class="a-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>زمان</th><th>موبایل</th><th>نوع</th><th>الگو</th><th>وضعیت</th><th>پاسخ IPPanel</th></tr></thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="text-nowrap">{{ jdate($log->created_at, 'yyyy/MM/dd HH:mm') }}</td>
                    <td dir="ltr" class="text-end">{{ $log->mobile }}</td>
                    <td>{{ \App\Models\SmsLog::EVENTS[$log->event] ?? $log->event }}</td>
                    <td dir="ltr" class="text-end small">{{ $log->pattern }}</td>
                    <td><span class="badge {{ $log->status === 'sent' ? 'text-bg-success' : ($log->status === 'failed' ? 'text-bg-danger' : 'text-bg-light') }}">{{ ['sent' => 'ارسال شد', 'failed' => 'ناموفق', 'pending' => 'در صف'][$log->status] ?? $log->status }}</span></td>
                    <td class="small text-secondary text-break" style="max-width: 320px">{{ \Illuminate\Support\Str::limit($log->response, 160) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-5">هنوز پیامکی فرستاده نشده.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
