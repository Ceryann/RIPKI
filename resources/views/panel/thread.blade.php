{{-- Percakapan per lamaran. Variabel: $application, $messages, $viewerRole ('hr' | 'seeker'). Polling 15 detik. --}}
@php($lastId = $messages->last()?->id ?? 0)
<section class="rounded-lg border border-slate-200 bg-white" aria-labelledby="thread-title">
    <div class="border-b border-slate-200 px-4 py-3">
        <h2 id="thread-title" class="font-semibold">Pesan</h2>
    </div>

    <div id="thread" class="max-h-[28rem] overflow-y-auto px-4 py-4"
         data-poll-url="{{ route('messages.index', $application) }}" data-last-id="{{ $lastId }}">
        <p id="thread-empty" @class(['text-sm text-slate-500', 'hidden' => $messages->isNotEmpty()])>Belum ada pesan. Mulai percakapan di bawah.</p>
        <ul id="thread-list" class="space-y-3">
            @foreach ($messages as $message)
                @php($mine = $message->sender_role === $viewerRole)
                <li @class(['flex', 'justify-end' => $mine, 'justify-start' => ! $mine])>
                    <div @class([
                        'max-w-[85%] rounded-lg px-3 py-2',
                        'bg-indigo-600 text-white' => $mine,
                        'bg-slate-100 text-slate-800' => ! $mine,
                    ])>
                        <p class="text-xs opacity-75">{{ $message->senderLabel() }} · {{ $message->created_at->format('d/m/Y H:i') }}</p>
                        <p class="whitespace-pre-line text-sm">{{ $message->body }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    <form method="POST" action="{{ route('messages.store', $application) }}" class="border-t border-slate-200 p-4">
        @csrf
        <label for="message-body" class="sr-only">Tulis pesan</label>
        <textarea id="message-body" name="body" rows="3" maxlength="2000" required
                  class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                  placeholder="Tulis pesan…">{{ old('body') }}</textarea>
        <div class="mt-2 flex items-center justify-between gap-3">
            <p class="text-xs text-slate-500">Pesan baru muncul otomatis setiap 15 detik.</p>
            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Kirim pesan</button>
        </div>
    </form>
</section>

<script>
(() => {
    const root = document.getElementById('thread');
    const list = document.getElementById('thread-list');
    const empty = document.getElementById('thread-empty');
    if (!root || !list) return;

    let lastId = Number(root.dataset.lastId) || 0;

    const render = (m) => {
        const li = document.createElement('li');
        li.className = 'flex ' + (m.mine ? 'justify-end' : 'justify-start');

        const box = document.createElement('div');
        box.className = 'max-w-[85%] rounded-lg px-3 py-2 ' + (m.mine ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-800');

        const meta = document.createElement('p');
        meta.className = 'text-xs opacity-75';
        meta.textContent = m.who + ' · ' + m.time;

        const body = document.createElement('p');
        body.className = 'whitespace-pre-line text-sm';
        body.textContent = m.body;

        box.append(meta, body);
        li.append(box);
        return li;
    };

    const poll = async () => {
        try {
            const res = await fetch(root.dataset.pollUrl + '?after=' + lastId, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
            });
            if (!res.ok) return;
            const data = await res.json();
            if (!data.messages.length) return;

            const nearBottom = root.scrollHeight - root.scrollTop - root.clientHeight < 80;
            data.messages.forEach((m) => {
                list.appendChild(render(m));
                lastId = Math.max(lastId, m.id);
            });
            if (empty) empty.classList.add('hidden');
            if (nearBottom) root.scrollTop = root.scrollHeight;
        } catch (e) {
            // Gagal sesaat (offline dsb.): coba lagi di putaran berikutnya.
        }
    };

    root.scrollTop = root.scrollHeight;
    setInterval(() => { if (!document.hidden) poll(); }, 15000);
})();
</script>
