export default function () {
    const composer = document.querySelector('[data-story-composer]');

    if (!composer) {
        return;
    }

    const file = composer.querySelector('[data-story-file]');
    const preview = composer.querySelector('[data-story-preview]');

    document.querySelector('[data-story-compose]').addEventListener('click', () => composer.showModal());

    file.addEventListener('change', () => {
        const [photo] = file.files;

        URL.revokeObjectURL(preview.src);
        preview.hidden = !photo;

        if (photo) {
            preview.src = URL.createObjectURL(photo);
        }
    });

    if ('storyReopen' in composer.dataset) {
        composer.showModal();
    }
}
