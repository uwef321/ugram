const POLL_INTERVAL = 4000;
const BOTTOM_THRESHOLD = 80;

const failureText = {
    401: 'Not sent. You are logged out, so log in again first.',
    419: 'Not sent. This page expired, so copy your text and reload.',
    429: 'Not sent. Too many messages at once, so wait a minute.',
};

export default function () {
    const chat = document.querySelector('[data-chat]');

    if (!chat) {
        return;
    }

    const log = chat.querySelector('[data-chat-log]');
    log.scrollTop = log.scrollHeight;

    if (chat.dataset.pollUrl) {
        startLiveChat(chat, log);
    }
}

function startLiveChat(chat, log) {
    const list = chat.querySelector('[data-chat-list]');
    const template = chat.querySelector('[data-chat-template]');
    const jump = chat.querySelector('[data-chat-jump]');
    let lastId = Number(chat.dataset.lastId);
    let pending = Promise.resolve();
    let atBottom = true;
    let timer;

    const scrollToBottom = () => {
        log.scrollTop = log.scrollHeight;
        jump.hidden = true;
    };

    const showMessages = (messages) => {
        chat.querySelector('[data-chat-empty]')?.remove();
        list.append(...messages.map((message) => createBubble(template, message)));
        lastId = messages.at(-1).id;
        updateConversation(messages.at(-1));

        if (atBottom) {
            scrollToBottom();
        } else {
            jump.hidden = false;
        }
    };

    const fetchNew = async () => {
        const response = await fetch(`${chat.dataset.pollUrl}?after=${lastId}`, {
            headers: { Accept: 'application/json' },
        });

        if (!response.ok) {
            return;
        }

        const { messages, seen } = await response.json();

        if (messages.length) {
            showMessages(messages);
        }

        markSeen(list, seen);
    };

    const refresh = () => {
        pending = pending.then(fetchNew).catch(() => {});

        return pending;
    };

    const schedule = () => {
        clearTimeout(timer);

        if (!document.hidden) {
            timer = setTimeout(() => refresh().then(schedule), POLL_INTERVAL);
        }
    };

    document.addEventListener('visibilitychange', () => {
        clearTimeout(timer);

        if (!document.hidden) {
            refresh().then(schedule);
        }
    });

    log.addEventListener('scroll', () => {
        atBottom = log.scrollHeight - log.scrollTop - log.clientHeight < BOTTOM_THRESHOLD;

        if (atBottom) {
            jump.hidden = true;
        }
    });

    new ResizeObserver(() => {
        if (atBottom) {
            scrollToBottom();
        }
    }).observe(log);

    jump.addEventListener('click', scrollToBottom);

    wireComposer(chat.querySelector('[data-chat-form]'), async () => {
        await refresh();
        scrollToBottom();
    });

    schedule();
}

function wireComposer(form, onSent) {
    const input = form.querySelector('[data-chat-input]');
    const button = form.querySelector('[data-chat-send]');
    const error = form.querySelector('[data-chat-error]');

    const setSending = (sending) => {
        input.readOnly = sending;
        button.disabled = sending;
    };

    const showError = (text) => {
        error.textContent = text;
        input.setAttribute('aria-invalid', Boolean(text));
    };

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (input.readOnly || !input.value.trim()) {
            return;
        }

        setSending(true);
        const failure = await send(form);
        setSending(false);
        showError(failure);
        input.focus();

        if (!failure) {
            input.value = '';
            await onSent();
        }
    });
}

async function send(form) {
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: new FormData(form),
        });

        if (response.ok) {
            return '';
        }

        if (response.status === 422) {
            const { errors } = await response.json();

            return `Not sent. ${errors.body[0]}`;
        }

        return failureText[response.status] ?? 'Not sent. Something went wrong, so try again.';
    } catch {
        return 'Not sent. Check your connection and try again.';
    }
}

function createBubble(template, message) {
    const bubble = template.content.firstElementChild.cloneNode(true);
    const day = bubble.querySelector('[data-day]');
    const time = bubble.querySelector('[data-time]');

    bubble.dataset.message = message.id;
    bubble.toggleAttribute('data-mine', message.mine);
    bubble.toggleAttribute('data-joined', message.joined);
    bubble.querySelector('[data-author]').textContent = message.author;
    bubble.querySelector('[data-body]').textContent = message.body;
    day.textContent = message.day ?? '';
    day.hidden = !message.day;
    time.textContent = message.time;
    time.dateTime = message.sentAt;

    return bubble;
}

function markSeen(list, seenId) {
    list.querySelectorAll('[data-message]').forEach((bubble) => {
        bubble.querySelector('[data-seen]').hidden = Number(bubble.dataset.message) !== seenId;
    });
}

function updateConversation(message) {
    const row = document.querySelector('[data-current-chat]');

    if (!row) {
        return;
    }

    const time = row.querySelector('[data-chat-time]');

    row.querySelector('[data-chat-preview]').textContent = message.mine ? `You: ${message.body}` : message.body;
    time.textContent = message.time;
    time.dateTime = message.sentAt;
    row.parentElement.prepend(row);
}
