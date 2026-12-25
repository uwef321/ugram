const slideDuration = 5000;
const longestTap = 250;
const seenKey = 'seen-stories';
const keySteps = { ArrowLeft: -1, ArrowRight: 1 };

function readSeen(slides) {
    const stored = JSON.parse(localStorage.getItem(seenKey) ?? '[]');

    return new Set(slides.map((slide) => slide.dataset.storySlide).filter((id) => stored.includes(id)));
}

export default function () {
    const viewer = document.querySelector('[data-story-viewer]');

    if (!viewer) {
        return;
    }

    const stage = viewer.querySelector('[data-story-stage]');
    const toggle = viewer.querySelector('[data-story-toggle]');
    const reels = [...viewer.querySelectorAll('[data-story-reel]')];
    const slides = [...viewer.querySelectorAll('[data-story-slide]')];

    let position = 0;
    let progress = null;
    let paused = false;
    let held = false;
    let pressedAt = 0;

    const seen = readSeen(slides);

    const isUnseen = (slide) => !seen.has(slide.dataset.storySlide);

    const showUnseenMarks = () => {
        document.querySelectorAll('[data-story-open]').forEach((card) => {
            const mark = card.querySelector('[data-story-unseen]');

            if (mark) {
                mark.hidden = !slidesOf(card.dataset.storyOpen).some(isUnseen);
            }
        });
    };

    const remember = (slide) => {
        seen.add(slide.dataset.storySlide);
        localStorage.setItem(seenKey, JSON.stringify([...seen]));
        showUnseenMarks();
    };

    const slidesOf = (person) => slides.filter((slide) => slide.closest('[data-story-reel]').dataset.storyReel === person);

    const photo = (index) => slides[index]?.querySelector('img');

    const sync = () => {
        if (!viewer.open || !progress) {
            return;
        }

        const waiting = paused || held || !photo(position).complete || viewer.querySelector('details[open]');

        waiting ? progress.pause() : progress.play();
    };

    const setPaused = (value) => {
        paused = value;
        toggle.textContent = paused ? 'Play' : 'Pause';
        sync();
    };

    const startProgress = (reel, slide) => {
        const step = [...reel.querySelectorAll('[data-story-slide]')].indexOf(slide);
        const bars = [...reel.querySelectorAll('[data-story-bar]')];

        bars.forEach((bar, index) => {
            bar.style.scale = index < step ? '1 1' : '0 1';
        });

        progress = bars[step].animate({ scale: ['0 1', '1 1'] }, { duration: slideDuration, fill: 'forwards' });
        progress.onfinish = () => show(position + 1);
    };

    const show = (index) => {
        if (index >= slides.length) {
            viewer.close();
            return;
        }

        progress?.cancel();
        position = Math.max(index, 0);

        const slide = slides[position];
        const reel = slide.closest('[data-story-reel]');

        viewer.querySelectorAll('details[open]').forEach((details) => details.removeAttribute('open'));
        reels.forEach((item) => (item.hidden = item !== reel));
        slides.forEach((item) => (item.hidden = item !== slide));
        photo(position + 1)?.setAttribute('loading', 'eager');

        remember(slide);
        startProgress(reel, slide);
        sync();
    };

    const open = (person) => {
        const own = slidesOf(person);

        held = false;
        viewer.showModal();
        setPaused(matchMedia('(prefers-reduced-motion: reduce)').matches);
        show(slides.indexOf(own.find(isUnseen) ?? own[0]));
    };

    const release = () => {
        held = false;
        sync();
    };

    document.querySelectorAll('[data-story-open]').forEach((card) => {
        card.addEventListener('click', () => open(card.dataset.storyOpen));
    });

    viewer.querySelectorAll('[data-story-step]').forEach((button) => {
        button.addEventListener('click', () => show(position + Number(button.dataset.storyStep)));
    });

    toggle.addEventListener('click', () => setPaused(!paused));

    stage.addEventListener('pointerdown', (event) => {
        held = true;
        pressedAt = event.timeStamp;
        sync();
    });

    stage.addEventListener('click', (event) => {
        if (event.target.closest('a, button, details') || event.timeStamp - pressedAt > longestTap) {
            return;
        }

        const { left, width } = stage.getBoundingClientRect();

        show(position + (event.clientX < left + width / 3 ? -1 : 1));
    });

    stage.addEventListener('contextmenu', (event) => event.preventDefault());
    window.addEventListener('pointerup', release);
    window.addEventListener('pointercancel', release);

    document.addEventListener('keydown', (event) => {
        if (!viewer.open) {
            return;
        }

        if (event.key in keySteps) {
            event.preventDefault();
            show(position + keySteps[event.key]);
        }

        if (event.key === ' ' && !event.target.closest('a, button, summary')) {
            event.preventDefault();
            setPaused(!paused);
        }
    });

    document.addEventListener('visibilitychange', () => document.hidden && viewer.open && setPaused(true));

    ['load', 'error', 'toggle'].forEach((name) => viewer.addEventListener(name, sync, true));

    viewer.addEventListener('close', () => {
        progress?.cancel();
        progress = null;
    });

    showUnseenMarks();
}
