const showFollowState = (button, { following, followers }) => {
    button.dataset.following = following;
    button.querySelector('[data-follow-label]').textContent = following ? 'Following' : 'Follow';

    document.querySelectorAll(`[data-followers-of="${button.dataset.follow}"]`).forEach((count) => {
        count.textContent = followers.toLocaleString('en');
        count.nextElementSibling.textContent = followers === 1 ? 'follower' : 'followers';
    });
};

const toggleFollow = async (form, button) => {
    button.setAttribute('aria-disabled', 'true');

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: new FormData(form),
        });

        if (!response.ok) {
            form.submit();
            return;
        }

        showFollowState(button, await response.json());
    } catch {
        button.querySelector('[data-follow-label]').textContent = 'Try again';
    } finally {
        button.removeAttribute('aria-disabled');
    }
};

const wireFollowButtons = () => {
    document.addEventListener('submit', (event) => {
        const button = event.target.querySelector('[data-follow]');

        if (!button) {
            return;
        }

        event.preventDefault();

        if (button.getAttribute('aria-disabled') !== 'true') {
            toggleFollow(event.target, button);
        }
    });
};

const wirePhotoPreview = () => {
    const field = document.querySelector('[data-photo-field]');

    if (!field) {
        return;
    }

    const input = field.querySelector('input[type="file"]');
    const preview = field.querySelector('[data-photo-preview]');

    input.addEventListener('change', () => {
        const [photo] = input.files;

        URL.revokeObjectURL(preview.src);
        preview.hidden = !photo?.type.startsWith('image/');
        preview.src = preview.hidden ? 'data:,' : URL.createObjectURL(photo);
    });
};

export default function () {
    wireFollowButtons();
    wirePhotoPreview();
}
