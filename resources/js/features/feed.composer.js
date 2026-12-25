const MAX_BYTES = 8 * 1024 * 1024;
const TYPES = ['image/jpeg', 'image/png', 'image/webp'];

const problemWith = (photo) => {
    if (!TYPES.includes(photo.type)) {
        return 'Use a JPG, PNG or WebP photo.';
    }

    return photo.size > MAX_BYTES ? 'Use a photo smaller than 8 MB.' : '';
};

const wirePicker = () => {
    const zone = document.querySelector('[data-picker]');

    if (!zone) {
        return;
    }

    const input = zone.querySelector('input[type="file"]');
    const preview = zone.querySelector('[data-picker-preview]');
    const change = document.querySelector('[data-picker-change]');
    const error = document.querySelector('[data-picker-error]');

    const refresh = () => {
        const [photo] = input.files;
        const problem = photo ? problemWith(photo) : '';

        if (problem) {
            input.value = '';
        }

        const usable = Boolean(photo) && !problem;

        URL.revokeObjectURL(preview.src);
        error.textContent = problem;
        zone.toggleAttribute('data-chosen', usable);
        preview.hidden = !usable;
        change.hidden = !usable;

        if (usable) {
            preview.src = URL.createObjectURL(photo);
        } else {
            preview.removeAttribute('src');
        }
    };

    input.addEventListener('change', refresh);
    change.addEventListener('click', () => input.click());

    zone.addEventListener('dragover', (event) => {
        event.preventDefault();
        zone.toggleAttribute('data-dragging', true);
    });

    zone.addEventListener('dragleave', (event) => {
        if (!zone.contains(event.relatedTarget)) {
            zone.removeAttribute('data-dragging');
        }
    });

    zone.addEventListener('drop', (event) => {
        event.preventDefault();
        zone.removeAttribute('data-dragging');

        if (event.dataTransfer.files.length) {
            const chosen = new DataTransfer();

            chosen.items.add(event.dataTransfer.files[0]);
            input.files = chosen.files;
            refresh();
        }
    });

    if (input.files.length) {
        refresh();
    }
};

const wireCounter = () => {
    const field = document.querySelector('[data-counted]');

    if (!field) {
        return;
    }

    const input = field.querySelector('textarea');
    const total = field.querySelector('[data-counted-total]');
    const count = () => (total.textContent = `${input.value.length} of ${input.maxLength}`);

    total.hidden = false;
    input.addEventListener('input', count);
    count();
};

const wireSendOnce = () => {
    document.querySelectorAll('[data-send-once]').forEach((form) => {
        const button = form.querySelector('button:not([type="button"])');

        form.addEventListener('submit', () => (button.disabled = true));
        window.addEventListener('pageshow', () => (button.disabled = false));
    });
};

export default function () {
    wirePicker();
    wireCounter();
    wireSendOnce();
}
