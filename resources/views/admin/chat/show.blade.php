@extends('layouts.admin')
@section('title', 'گفتگوی آنلاین')

@section('content')
<p><a href="{{ route('admin.chat.index') }}" class="small">بازگشت به گفتگوها</a></p>
<section class="a-card mb-3 d-flex flex-wrap justify-content-between gap-2">
    <div><h2 class="h5 mb-1">{{ $conversation->visitor_name }}</h2>@if($conversation->visitor_mobile)<a href="tel:{{ $conversation->visitor_mobile }}" dir="ltr">{{ $conversation->visitor_mobile }}</a>@endif</div>
    <span class="badge text-bg-{{ $conversation->status === 'open' ? 'success' : 'secondary' }} align-self-start">{{ $conversation->status === 'open' ? 'باز' : 'بسته' }}</span>
</section>
<section class="a-card mb-3" data-admin-chat data-messages-url="{{ route('admin.chat.messages', $conversation) }}">
    <h3 class="h6 fw-bold">پیام‌ها <span class="small text-secondary fw-normal">به‌روزرسانی خودکار هنگام باز بودن این صفحه</span></h3>
    <div class="sk-admin-chat-messages" data-admin-chat-messages role="log" aria-live="polite" aria-relevant="additions text">
        @foreach($conversation->messages as $message)
            <article data-message-id="{{ $message->id }}" class="sk-admin-chat-message {{ $message->sender === 'admin' ? 'from-admin' : 'from-visitor' }}">
                <div class="d-flex justify-content-between gap-3 small mb-1"><b>{{ $message->sender === 'admin' ? 'پشتیبانی سیکو' : $conversation->visitor_name }}</b><time>{{ jdate($message->created_at, 'yyyy/MM/dd HH:mm') }}</time></div>
                <p class="mb-0" style="white-space:pre-wrap">{{ $message->body }}</p>
            </article>
        @endforeach
    </div>
</section>
<form method="POST" action="{{ route('admin.chat.reply', $conversation) }}" class="a-card" data-admin-chat-form>
    @csrf @method('PUT')
    <label for="chat-admin-message" class="form-label fw-bold">پاسخ شما</label>
    <textarea id="chat-admin-message" name="message" rows="3" maxlength="2000" class="form-control mb-3" placeholder="پاسخ کوتاه و روشن بنویسید…"></textarea>
    @error('message')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
    <div class="d-flex flex-wrap align-items-center gap-2"><label for="chat-admin-status" class="visually-hidden">وضعیت گفتگو</label>
        <select id="chat-admin-status" name="status" class="form-select w-auto"><option value="open" @selected($conversation->status === 'open')>گفتگو باز بماند</option><option value="closed" @selected($conversation->status === 'closed')>بستن گفتگو</option></select>
        <button class="btn btn-primary" type="submit">ارسال و ذخیره</button>
    </div>
</form>
@push('scripts')
<script>
(() => {
  const section = document.querySelector('[data-admin-chat]');
  if (!section) return;
  const list = section.querySelector('[data-admin-chat-messages]');
  let lastId = Math.max(0, ...[...list.querySelectorAll('[data-message-id]')].map(node => Number(node.dataset.messageId)));
  const poll = async () => {
    try {
      const response = await fetch(`${section.dataset.messagesUrl}?after=${lastId}`, { headers: { 'Accept': 'application/json' } });
      if (!response.ok) return;
      const data = await response.json();
      data.messages.forEach(message => {
        if (message.id <= lastId) return;
        const article = document.createElement('article'); article.dataset.messageId = message.id;
        article.className = `sk-admin-chat-message ${message.sender === 'admin' ? 'from-admin' : 'from-visitor'}`;
        const head = document.createElement('div'); head.className = 'd-flex justify-content-between gap-3 small mb-1';
        const sender = document.createElement('b'); sender.textContent = message.sender === 'admin' ? 'پشتیبانی سیکو' : @json($conversation->visitor_name);
        const time = document.createElement('time'); time.textContent = message.time;
        const body = document.createElement('p'); body.className = 'mb-0'; body.style.whiteSpace = 'pre-wrap'; body.textContent = message.body;
        head.append(sender, time); article.append(head, body); list.appendChild(article); lastId = message.id;
      });
      if (data.messages.length) list.scrollTop = list.scrollHeight;
    } catch { /* The next poll retries if the connection briefly drops. */ }
  };
  list.scrollTop = list.scrollHeight;
  setInterval(poll, 5000);
})();
</script>
@endpush
@endsection
