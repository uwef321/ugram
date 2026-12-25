const fetchPage = async (url) => {
    const response = await fetch(url);

    if (!response.ok) {
        throw new Error(response.statusText);
    }

    return new DOMParser().parseFromString(await response.text(), 'text/html');
};

const append = (feed, pages, page) => {
    const posts = [...page.querySelectorAll('[data-feed] > [data-post]')].map((post) => document.importNode(post, true));
    const next = page.querySelector('[data-feed-next]');

    feed.append(...posts);

    if (next) {
        pages.querySelector('[data-feed-next]').href = next.href;
    } else {
        pages.querySelector('[data-feed-next]').remove();
    }

    posts[0]?.querySelector('a')?.focus({ preventScroll: true });
};

export default function () {
    const feed = document.querySelector('[data-feed]');
    const pages = document.querySelector('[data-feed-pages]');

    if (!feed || !pages) {
        return;
    }

    pages.addEventListener('click', async (event) => {
        const link = event.target.closest('[data-feed-next]');

        if (!link || event.ctrlKey || event.metaKey || event.shiftKey) {
            return;
        }

        event.preventDefault();

        if (link.getAttribute('aria-disabled') === 'true') {
            return;
        }

        link.setAttribute('aria-disabled', 'true');

        try {
            append(feed, pages, await fetchPage(link.href));
            link.removeAttribute('aria-disabled');
        } catch {
            window.location.assign(link.href);
        }
    });
}
