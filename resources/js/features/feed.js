const pending = new WeakSet();
const fading = new WeakMap();

const read = (form) => {
    const count = form.querySelector('[data-likes]');

    return {
        active: form.querySelector('button').getAttribute('aria-pressed') === 'true',
        total: count ? Number(count.textContent) : null,
    };
};

const show = (form, { active, total }) => {
    form.querySelector('button').setAttribute('aria-pressed', active);
    form.elements[form.dataset.mark].value = active ? 0 : 1;

    if (total !== null) {
        form.querySelector('[data-likes]').textContent = total;
    }
};

const toggle = async (form) => {
    const before = read(form);
    const body = new FormData(form);
    const active = !before.active;

    pending.add(form);
    show(form, { active, total: before.total === null ? null : before.total + (active ? 1 : -1) });

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body,
        });

        if (!response.ok) {
            show(form, before);
            form.submit();
            return;
        }

        const answer = await response.json();

        show(form, { active: answer[form.dataset.mark], total: before.total === null ? null : answer.likes });
    } catch {
        show(form, before);
    } finally {
        pending.delete(form);
    }
};

const circle = (photo) => {
    const loop = photo.querySelector('[data-pencil]');

    clearTimeout(fading.get(loop));
    loop.setAttribute('hidden', '');
    loop.getBoundingClientRect();
    loop.removeAttribute('hidden');
    fading.set(
        loop,
        setTimeout(() => loop.setAttribute('hidden', ''), 1400),
    );
};

const likePhoto = (photo) => {
    const form = photo.closest('[data-post]')?.querySelector('[data-mark="liked"]');

    if (!form) {
        return;
    }

    circle(photo);

    if (!read(form).active) {
        form.requestSubmit();
    }
};

export default function () {
    document.addEventListener('submit', (event) => {
        if (!event.target.matches('[data-mark]')) {
            return;
        }

        event.preventDefault();

        if (!pending.has(event.target)) {
            toggle(event.target);
        }
    });

    document.addEventListener('dblclick', (event) => {
        const photo = event.target.closest('[data-photo]');

        if (photo) {
            likePhoto(photo);
        }
    });
}
