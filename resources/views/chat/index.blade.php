@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 fw-semibold d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle" style="width:10px;height:10px;background:linear-gradient(135deg,#4f46e5,#06b6d4)"></div>
                        <span>Assistant</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button id="theme-btn" class="btn btn-sm btn-outline-dark" title="Toggle theme">Theme</button>
                        <button id="reset-btn" class="btn btn-sm btn-outline-secondary">New chat</button>
                    </div>
                </div>
                <div class="card-body">
                    <style>
                        .chat-box{height:480px;overflow-y:auto;border-radius:12px;padding:16px;background:var(--chat-bg,#fafafa)}
                        .bubble{padding:10px 12px;border-radius:12px;max-width:80%;position:relative}
                        .bubble.assistant{background:var(--assistant-bg,#f0f4ff);border-top-left-radius:4px}
                        .bubble.user{background:var(--user-bg,#e9f7ef);border-top-right-radius:4px}
                        .avatar{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700}
                        .avatar.assistant{background:linear-gradient(135deg,#4f46e5,#06b6d4)}
                        .avatar.user{background:#16a34a}
                        .meta{font-size:12px;color:#6b7280;margin-top:4px}
                        .copy-btn{position:absolute;right:8px;top:8px;border:none;background:transparent;color:#6b7280}
                        .typing{display:inline-block;width:38px}
                        .typing span{display:inline-block;width:8px;height:8px;margin-right:3px;background:#cbd5e1;border-radius:50%;animation:b 1.4s infinite}
                        .typing span:nth-child(2){animation-delay:.2s}
                        .typing span:nth-child(3){animation-delay:.4s}
                        @keyframes b{0%,80%,100%{transform:scale(0)}40%{transform:scale(1)}}
                        .dark .card{background:#0b1220;color:#e5e7eb}
                        .dark .chat-box{background:#0f172a}
                        .dark .bubble.assistant{background:#111827}
                        .dark .bubble.user{background:#0b3d2a}
                        .dark .meta{color:#94a3b8}
                    </style>
                    <div id="chat-box" class="chat-box mb-3">
                        <div class="d-flex mb-3 align-items-start gap-2">
                            <div class="avatar assistant">A</div>
                            <div>
                                <div class="bubble assistant">Hi! Ask me anything. I will answer concisely.</div>
                                <div class="meta">Assistant</div>
                            </div>
                        </div>
                    </div>
                    <form id="message-form" class="mt-2">
                        <div class="input-group">
                            <textarea class="form-control" id="message" rows="1" style="resize:none" placeholder="Type your question… (Shift+Enter = newline)"></textarea>
                            <button class="btn btn-primary" type="submit">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const root = document.documentElement;
const applyTheme = () => {
    const t = localStorage.getItem('theme') || 'light';
    if (t === 'dark') document.body.classList.add('dark'); else document.body.classList.remove('dark');
};
applyTheme();

document.getElementById('theme-btn').addEventListener('click', (e)=>{
    e.preventDefault();
    const t = localStorage.getItem('theme') === 'dark' ? 'light' : 'dark';
    localStorage.setItem('theme', t); applyTheme();
});

document.getElementById('message-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const input = document.getElementById('message');
    const text = input.value.trim();
    if (!text) return;
    appendChat('You', text);
    input.value = '';
    const typing = showTyping();
    const res = await fetch(`{{ route('chat.message') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': `{{ csrf_token() }}`,
        },
        body: JSON.stringify({ message: text }),
    });
    const json = await res.json();
    hideTyping(typing);
    if (json.ok) appendChat('Assistant', json.answer, true); else appendChat('System', 'Request failed');
});

document.getElementById('message').addEventListener('keydown', (e)=>{
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        document.getElementById('message-form').dispatchEvent(new Event('submit'));
    }
});

document.getElementById('reset-btn').addEventListener('click', async (e) => {
    e.preventDefault();
    await fetch(`{{ route('chat.reset') }}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': `{{ csrf_token() }}` },
    });
    const box = document.getElementById('chat-box');
    box.innerHTML = '';
    const row = document.createElement('div');
    row.className = 'd-flex mb-3 align-items-start gap-2';
    const avatar = document.createElement('div'); avatar.className='avatar assistant'; avatar.textContent='A';
    const wrap = document.createElement('div');
    const bubble = document.createElement('div'); bubble.className='bubble assistant'; bubble.textContent='Hi! Ask me anything. I will answer concisely.';
    const meta = document.createElement('div'); meta.className='meta'; meta.textContent='Assistant';
    wrap.appendChild(bubble); wrap.appendChild(meta);
    row.appendChild(avatar); row.appendChild(wrap);
    box.appendChild(row);
});

function appendChat(sender, text, canCopy=false) {
    const box = document.getElementById('chat-box');
    const row = document.createElement('div');
    row.className = 'd-flex mb-3 align-items-start gap-2 ' + (sender === 'You' ? 'justify-content-end flex-row-reverse' : '');
    const avatar = document.createElement('div');
    avatar.className = 'avatar ' + (sender === 'You' ? 'user' : 'assistant');
    avatar.textContent = sender === 'You' ? 'U' : 'A';
    const wrap = document.createElement('div');
    const bubble = document.createElement('div');
    bubble.className = 'bubble ' + (sender === 'You' ? 'user' : 'assistant');
    bubble.innerHTML = escapeHtml(text).replace(/\n/g, '<br/>');
    if (canCopy) {
        const btn = document.createElement('button');
        btn.className = 'copy-btn';
        btn.innerHTML = 'Copy';
        btn.addEventListener('click', ()=>navigator.clipboard.writeText(text));
        bubble.appendChild(btn);
    }
    const meta = document.createElement('div'); meta.className='meta'; meta.textContent = sender + ' • ' + new Date().toLocaleTimeString();
    wrap.appendChild(bubble); wrap.appendChild(meta);
    row.appendChild(avatar); row.appendChild(wrap);
    box.appendChild(row);
    box.scrollTop = box.scrollHeight;
}

function showTyping() {
    const box = document.getElementById('chat-box');
    const row = document.createElement('div');
    row.className = 'd-flex mb-3 align-items-start gap-2';
    const avatar = document.createElement('div'); avatar.className='avatar assistant'; avatar.textContent='A';
    const bubble = document.createElement('div'); bubble.className='bubble assistant';
    const dots = document.createElement('div'); dots.className='typing'; dots.innerHTML='<span></span><span></span><span></span>';
    bubble.appendChild(dots);
    row.appendChild(avatar); row.appendChild(bubble);
    box.appendChild(row);
    box.scrollTop = box.scrollHeight;
    return row;
}

function hideTyping(node){ if(node && node.parentNode) node.parentNode.removeChild(node); }

function escapeHtml(str) {
    return str
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;');
}
</script>
@endsection


