<aside class="sk-live-chat" data-live-chat
       data-poll-url="{{ route('chat.messages') }}"
       data-start-url="{{ route('chat.start') }}"
       data-send-url="{{ route('chat.send') }}"
       data-close-url="{{ route('chat.close') }}">
    <button class="sk-live-chat-toggle" type="button" data-chat-toggle aria-expanded="false" aria-controls="liveChatPanel" aria-label="باز کردن گفتگوی آنلاین">
        <i class="bi bi-chat-dots-fill" aria-hidden="true"></i><span>گفتگوی آنلاین</span>
    </button>
    <section id="liveChatPanel" class="sk-live-chat-panel" data-chat-panel hidden aria-labelledby="liveChatTitle">
        <header class="sk-live-chat-head">
            <span class="sk-chat-avatar" aria-hidden="true"><i class="bi bi-headset"></i></span>
            <div class="flex-grow-1"><h2 id="liveChatTitle">پشتیبانی سیکو</h2><p data-chat-status>پیامت رو بفرست؛ پاسخ همین‌جا نمایش داده می‌شه.</p></div>
            <button type="button" class="sk-chat-close" data-chat-toggle aria-label="بستن پنجره‌ی گفتگو"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
        </header>
        <div class="sk-live-chat-body">
            <div class="sk-chat-welcome" data-chat-welcome><i class="bi bi-stars" aria-hidden="true"></i><span>سلام! چطور می‌تونیم راهنمایی‌ات کنیم؟</span></div>
            <div class="sk-chat-messages" data-chat-messages role="log" aria-live="polite" aria-relevant="additions text" aria-label="پیام‌های گفتگو"></div>
            <div class="sk-chat-closed" data-chat-closed hidden role="status">این گفتگو بسته شده. برای شروع دوباره، پیام تازه‌ای بنویس.</div>
            <p class="sk-chat-error" data-chat-error role="alert" hidden></p>
            <form class="sk-chat-form" data-chat-start hidden>
                <label for="chat-name">نام شما</label>
                <input id="chat-name" name="name" class="form-control" maxlength="120" autocomplete="name" value="{{ old('name', auth()->user()?->name) }}" required>
                <label for="chat-mobile">شماره‌ی همراه <span>(اختیاری)</span></label>
                <input id="chat-mobile" name="mobile" class="form-control" inputmode="tel" dir="ltr" autocomplete="tel" placeholder="09121234567" value="{{ auth()->user()?->mobile }}">
                <label for="chat-first-message">پیامت</label>
                <textarea id="chat-first-message" name="message" rows="2" maxlength="2000" class="form-control" placeholder="چطور می‌تونیم کمکت کنیم؟" required></textarea>
                <button class="btn btn-sk w-100" type="submit">شروع گفتگو <i class="bi bi-send ms-1" aria-hidden="true"></i></button>
            </form>
            <form class="sk-chat-form" data-chat-reply hidden>
                <label class="visually-hidden" for="chat-reply-message">پیام شما</label>
                <div class="sk-chat-compose"><textarea id="chat-reply-message" name="message" rows="1" maxlength="2000" class="form-control" placeholder="نوشتن پیام…" required></textarea><button type="submit" aria-label="ارسال پیام"><i class="bi bi-send-fill" aria-hidden="true"></i></button></div>
                <button type="button" class="sk-chat-end" data-chat-end>پایان گفتگو</button>
            </form>
            <a class="sk-chat-contact-link" href="{{ route('pages.contact') }}">ارتباط از راه صفحه‌ی تماس با ما</a>
        </div>
    </section>
</aside>

@push('scripts')
<script>
(() => {
  const root = document.querySelector('[data-live-chat]');
  if (!root) return;
  const panel = root.querySelector('[data-chat-panel]');
  const toggles = root.querySelectorAll('[data-chat-toggle]');
  const messages = root.querySelector('[data-chat-messages]');
  const startForm = root.querySelector('[data-chat-start]');
  const replyForm = root.querySelector('[data-chat-reply]');
  const closedNote = root.querySelector('[data-chat-closed]');
  const errorNote = root.querySelector('[data-chat-error]');
  const statusNote = root.querySelector('[data-chat-status]');
  const welcome = root.querySelector('[data-chat-welcome]');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
  let lastId = 0, conversationStatus = null, pollTimer = null, busy = false;

  const showError = message => { errorNote.textContent = message; errorNote.hidden = false; };
  const addMessage = message => {
    if (message.id <= lastId) return;
    const item = document.createElement('article');
    item.className = `sk-chat-message ${message.sender === 'admin' ? 'from-team' : 'from-visitor'}`;
    const body = document.createElement('p'); body.textContent = message.body;
    const meta = document.createElement('time'); meta.textContent = message.time;
    item.append(body, meta); messages.appendChild(item); lastId = message.id;
  };
  const applyConversation = data => {
    conversationStatus = data.conversation?.status ?? null;
    if (!conversationStatus) {
      startForm.hidden = false; replyForm.hidden = true; closedNote.hidden = true;
      statusNote.textContent = 'پیامت رو بفرست؛ پاسخ همین‌جا نمایش داده می‌شه.';
      return;
    }
    startForm.hidden = conversationStatus === 'open';
    replyForm.hidden = conversationStatus !== 'open';
    closedNote.hidden = conversationStatus !== 'closed';
    statusNote.textContent = conversationStatus === 'open' ? 'گفتگوی شما فعال است؛ پاسخ پشتیبانی همین‌جا می‌آید.' : 'گفتگو بسته شده است.';
    welcome.hidden = messages.childElementCount > 0;
    data.messages.forEach(addMessage);
    messages.scrollTop = messages.scrollHeight;
  };
  const request = async (url, options = {}) => {
    const response = await fetch(url, { ...options, headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, ...(options.headers || {}) } });
    const data = await response.json();
    if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat()[0] || 'ارسال پیام انجام نشد. دوباره تلاش کن.');
    return data;
  };
  const poll = async () => {
    if (busy || panel.hidden) return;
    try { applyConversation(await request(`${root.dataset.pollUrl}?after=${lastId}`)); }
    catch { /* Keep the conversation visible; retry on the next interval. */ }
  };
  const setOpen = async open => {
    panel.hidden = !open;
    toggles.forEach(button => button.setAttribute('aria-expanded', String(open)));
    if (open) {
      await poll();
      if (!pollTimer) pollTimer = setInterval(poll, 5000);
      (conversationStatus === 'open' ? root.querySelector('#chat-reply-message') : root.querySelector('#chat-name'))?.focus();
    } else if (pollTimer) { clearInterval(pollTimer); pollTimer = null; }
  };
  toggles.forEach(button => button.addEventListener('click', () => setOpen(panel.hidden)));
  document.querySelectorAll('[data-open-live-chat]').forEach(button => button.addEventListener('click', () => setOpen(true)));

  const sendForm = async (form, url, applyResult = false) => {
    if (busy) return;
    busy = true; errorNote.hidden = true;
    const submit = form.querySelector('[type="submit"]'); submit?.setAttribute('disabled', '');
    try {
      const data = await request(url, { method: 'POST', body: new FormData(form) });
      if (applyResult) { lastId = 0; messages.replaceChildren(); applyConversation(data); }
      else { form.reset(); await poll(); }
    } catch (error) { showError(error.message); }
    finally { busy = false; submit?.removeAttribute('disabled'); }
  };
  startForm.addEventListener('submit', event => { event.preventDefault(); sendForm(startForm, root.dataset.startUrl, true); });
  replyForm.addEventListener('submit', event => { event.preventDefault(); sendForm(replyForm, root.dataset.sendUrl); });
  root.querySelector('[data-chat-end]').addEventListener('click', async () => {
    try {
      await request(root.dataset.closeUrl, { method: 'POST' });
      conversationStatus = 'closed'; replyForm.hidden = true; closedNote.hidden = false;
      startForm.hidden = false; statusNote.textContent = 'گفتگو بسته شد.';
      startForm.querySelector('[name="message"]').focus();
    } catch (error) { showError(error.message); }
  });
})();
</script>
@endpush
