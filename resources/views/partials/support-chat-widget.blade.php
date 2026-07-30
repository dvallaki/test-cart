<div data-support-chat data-support-chat-warm-url="{{ route('support.chat.warm') }}" class="fixed bottom-4 right-4 z-50">
    <div
        data-support-chat-panel
        class="mb-3 hidden h-[28rem] w-[22rem] max-w-[calc(100vw-2rem)] flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xl"
    >
        <div class="flex items-center justify-between border-b border-stone-200 bg-stone-900 px-4 py-3">
            <div>
                <p class="text-sm font-semibold text-white">Support</p>
                <p class="text-xs text-stone-300">Ask about products, shipping, or returns</p>
            </div>
            <button type="button" data-support-chat-close aria-label="Close chat" class="rounded-full p-1 text-stone-300 transition hover:bg-white/10 hover:text-white">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div data-support-chat-messages class="flex flex-1 flex-col gap-3 overflow-y-auto p-4">
            @forelse ($messages as $message)
                @continue(trim($message->content) === '')

                <div class="flex {{ $message->role->value === 'user' ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[85%] rounded-lg px-3 py-2 text-sm leading-relaxed {{ $message->role->value === 'user' ? 'bg-stone-900 text-white' : 'bg-stone-100 text-stone-800' }}">
                        {{ $message->content }}
                    </div>
                </div>
            @empty
                <p data-support-chat-empty class="text-sm text-stone-500">Say hello to get started.</p>
            @endforelse
        </div>

        <form data-support-chat-form action="{{ route('support.chat.send') }}" class="flex gap-2 border-t border-stone-200 p-3">
            @csrf
            <input
                type="text"
                name="message"
                required
                maxlength="2000"
                autocomplete="off"
                placeholder="Type your message…"
                class="flex-1 rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-stone-500 focus:outline-none"
            >
            <button type="submit" class="rounded-md bg-stone-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-stone-800">
                Send
            </button>
        </form>
    </div>

    <button
        type="button"
        data-support-chat-toggle
        aria-label="Open support chat"
        class="flex h-14 w-14 items-center justify-center rounded-full bg-stone-900 text-white shadow-xl transition hover:bg-stone-800"
    >
        <svg data-support-chat-icon-open class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm3.75 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm3.75 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
        </svg>
        <svg data-support-chat-icon-close class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>
