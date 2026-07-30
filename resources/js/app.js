document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.querySelector('[data-hero-carousel]');
    if (!carousel) return;

    const slides = [...carousel.querySelectorAll('[data-slide]')];
    const dots = [...carousel.querySelectorAll('[data-dot]')];
    let index = 0;
    let timer;

    const show = (next) => {
        slides[index].classList.add('opacity-0', 'pointer-events-none');
        dots[index].classList.replace('bg-stone-900', 'bg-stone-300');

        index = next;

        slides[index].classList.remove('opacity-0', 'pointer-events-none');
        dots[index].classList.replace('bg-stone-300', 'bg-stone-900');
    };

    const restart = () => {
        clearInterval(timer);
        timer = setInterval(() => show((index + 1) % slides.length), 5000);
    };

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            if (i !== index) show(i);
            restart();
        });
    });

    restart();
});

document.addEventListener('DOMContentLoaded', () => {
    const root = document.querySelector('[data-support-chat]');
    if (!root) return;

    const panel = root.querySelector('[data-support-chat-panel]');
    const toggle = root.querySelector('[data-support-chat-toggle]');
    const closeButton = root.querySelector('[data-support-chat-close]');
    const iconOpen = root.querySelector('[data-support-chat-icon-open]');
    const iconClose = root.querySelector('[data-support-chat-icon-close]');
    const messages = root.querySelector('[data-support-chat-messages]');
    const form = root.querySelector('[data-support-chat-form]');
    const input = form.querySelector('input[name="message"]');
    const storageKey = 'support-chat-open';
    let warmed = false;

    const scrollToBottom = () => {
        messages.scrollTop = messages.scrollHeight;
    };

    const warmModel = () => {
        if (warmed) return;
        warmed = true;

        fetch(root.dataset.supportChatWarmUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
            },
        }).catch(() => {
            // Best-effort — a failed warm-up just means the first message pays the cold-load cost.
        });
    };

    const setOpen = (open) => {
        panel.classList.toggle('hidden', !open);
        panel.classList.toggle('flex', open);
        iconOpen.classList.toggle('hidden', open);
        iconClose.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-label', open ? 'Close support chat' : 'Open support chat');
        localStorage.setItem(storageKey, open ? '1' : '0');

        if (open) {
            scrollToBottom();
            input.focus();
            warmModel();
        }
    };

    toggle.addEventListener('click', () => setOpen(panel.classList.contains('hidden')));
    closeButton.addEventListener('click', () => setOpen(false));

    document.querySelectorAll('[data-support-chat-open]').forEach((button) => {
        button.addEventListener('click', () => setOpen(true));
    });

    const appendBubble = (role, content) => {
        const empty = messages.querySelector('[data-support-chat-empty]');
        empty?.remove();

        const row = document.createElement('div');
        row.className = `flex ${role === 'user' ? 'justify-end' : 'justify-start'}`;

        const bubble = document.createElement('div');
        bubble.className = `max-w-[85%] rounded-lg px-3 py-2 text-sm leading-relaxed ${
            role === 'user' ? 'bg-stone-900 text-white' : 'bg-stone-100 text-stone-800'
        }`;
        bubble.textContent = content;

        row.appendChild(bubble);
        messages.appendChild(row);
        scrollToBottom();

        return row;
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const message = input.value.trim();
        if (!message) return;

        // Build the request body before disabling/clearing the input — disabled fields are
        // excluded from FormData, so doing this after would silently drop "message" from the post.
        const body = new FormData(form);
        const csrfToken = form.querySelector('input[name="_token"]').value;

        input.value = '';
        input.disabled = true;

        appendBubble('user', message);
        const typing = appendBubble('assistant', '');
        const typingText = typing.querySelector('div');
        typingText.textContent = 'Typing…';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json, text/event-stream',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body,
            });

            if (!response.ok || !response.body || !response.headers.get('content-type')?.includes('text/event-stream')) {
                const data = await response.json();
                typingText.textContent = data.errors?.message?.[0] ?? data.message ?? 'Something went wrong. Please try again.';
                return;
            }

            const reader = response.body.getReader();
            const decoder = new TextDecoder();
            let buffer = '';
            let assistantText = '';
            let sawError = false;

            while (true) {
                const { value, done } = await reader.read();
                if (done) break;

                buffer += decoder.decode(value, { stream: true });
                const events = buffer.split('\n\n');
                buffer = events.pop();

                for (const rawEvent of events) {
                    const line = rawEvent.split('\n').find((l) => l.startsWith('data: '));
                    if (!line) continue;

                    const payload = line.slice(6);
                    if (payload === '[DONE]') continue;

                    const data = JSON.parse(payload);

                    if (data.error) {
                        sawError = true;
                        typingText.textContent = data.error;
                    } else if (data.delta) {
                        assistantText += data.delta;
                        typingText.textContent = assistantText;
                        scrollToBottom();
                    }
                }
            }

            if (!sawError && assistantText === '') {
                typingText.textContent = "I didn't catch that — could you try rephrasing?";
            }
        } catch {
            typingText.textContent = "Sorry, I couldn't reach support just now. Please try again.";
        } finally {
            input.disabled = false;
            input.focus();
            scrollToBottom();
        }
    });

    setOpen(localStorage.getItem(storageKey) === '1');
});

document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-recommendations-form]');
    if (!form) return;

    const button = form.querySelector('[data-recommendations-submit]');
    const status = form.querySelector('[data-recommendations-status]');

    form.addEventListener('submit', () => {
        button.disabled = true;
        button.textContent = 'Generating…';
        status.classList.remove('hidden');
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const root = document.querySelector('[data-ai-recommendations]');
    if (!root) return;

    const status = root.querySelector('[data-ai-recommendations-status]');
    const grid = root.querySelector('[data-ai-recommendations-grid]');

    const buildCard = (item) => {
        const link = document.createElement('a');
        link.href = item.url;
        link.className = 'group';

        const imageWrap = document.createElement('div');
        imageWrap.className = 'relative aspect-square overflow-hidden rounded-lg border border-stone-200 bg-white';

        const img = document.createElement('img');
        img.src = `https://loremflickr.com/480/480/${item.image_tag}?lock=${item.image_lock}`;
        img.alt = item.name;
        img.loading = 'lazy';
        img.className = 'h-full w-full object-cover transition duration-300 group-hover:scale-105';
        img.onerror = () => { img.style.display = 'none'; };
        imageWrap.appendChild(img);

        const body = document.createElement('div');
        body.className = 'mt-3';

        const category = document.createElement('p');
        category.className = 'text-[11px] font-medium uppercase tracking-wide text-stone-400';
        category.textContent = item.category;

        const name = document.createElement('p');
        name.className = 'mt-1 truncate text-sm font-medium text-stone-900 transition group-hover:text-stone-600';
        name.textContent = item.name;

        const price = document.createElement('p');
        price.className = 'mt-1 text-sm font-semibold text-stone-900';
        price.textContent = `$${Number(item.price).toFixed(2)}`;

        const reason = document.createElement('p');
        reason.className = 'mt-1 text-xs leading-relaxed text-stone-500';
        reason.textContent = item.reason;

        body.append(category, name, price, reason);
        link.append(imageWrap, body);

        return link;
    };

    status.classList.remove('hidden');

    fetch(root.dataset.aiRecommendationsUrl, {
        headers: { Accept: 'application/json' },
    })
        .then((response) => (response.ok ? response.json() : Promise.reject()))
        .then((data) => {
            if (!data.recommendations?.length) return;

            grid.replaceChildren(...data.recommendations.map(buildCard));
            status.textContent = 'AI recommended';
        })
        .catch(() => {
            // Leave the already-rendered related products in place.
        })
        .finally(() => {
            if (status.textContent !== 'AI recommended') {
                status.classList.add('hidden');
            }
        });
});
