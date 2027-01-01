'use strict';

/* Ochilish loaderi. Nuqta so'zdan so'zga sakraydi, oxirida uning ichidan sahifa ochiladi.
   Sayt birinchi ochilganda va sahifa yangilanganda chiqadi, bo'limlar orasida yurganda chiqmaydi. */
(() => {
    const STEP = 340;     // bitta sakrash, ms
    const HOLD = 200;     // "Yodla" so'zi turadigan vaqt
    const OPEN = 480;     // nuqta ochiladigan vaqt

    const loader = document.getElementById('loader');
    const reloaded = performance.getEntriesByType('navigation')[0]?.type === 'reload';
    let seen = false;
    try {
        seen = sessionStorage.getItem('yodla-opened') === '1';
        sessionStorage.setItem('yodla-opened', '1');
    } catch { /* xotira yopiq bo'lsa, loader shunchaki chiqadi */ }

    if ((seen && !reloaded) || matchMedia('(prefers-reduced-motion: reduce)').matches || !loader.animate) {
        loader.remove();
        return;
    }

    loader.classList.add('is-on');
    const words = [...loader.querySelectorAll('.loader-word')];
    const dot = loader.querySelector('.loader-dot');
    const stops = words.map(word => {
        const box = word.querySelector('i').getBoundingClientRect();
        return { x: box.left + box.width / 2, y: box.top + box.height / 2 };
    });
    const last = stops[stops.length - 1];
    const jumps = words.length - 1;
    const openAt = jumps * STEP + HOLD;

    /* So'zlar: harflar birin-ketin chiqadi, keyingi sakrashda xiralashib "unutiladi" */
    words.forEach((word, n) => {
        [...word.querySelectorAll('span')].forEach((letter, i) => letter.animate(
            [{ opacity: 0, transform: 'translateY(.4em)' }, { opacity: 1, transform: 'none' }],
            { delay: n * STEP + i * 14, duration: 130, easing: 'cubic-bezier(.2, .7, .2, 1)', fill: 'both' }
        ));
        if (n < jumps) {
            word.animate(
                [{ opacity: 1, filter: 'blur(0)' }, { opacity: 0, filter: 'blur(10px)' }],
                { delay: (n + 1) * STEP - 130, duration: 130, fill: 'forwards' }
            );
        }
    });

    /* Nuqta: har sakrash parabola, qo'nganda biroz yassilanadi */
    const height = parseFloat(getComputedStyle(words[0]).fontSize) * 1.15;
    const frames = [];
    for (let n = 0; n < jumps; n++) {
        for (let i = 0; i < 12; i++) {
            const t = i / 12;
            const x = stops[n].x + (stops[n + 1].x - stops[n].x) * t;
            const y = stops[n].y + (stops[n + 1].y - stops[n].y) * t - height * 4 * t * (1 - t);
            const shape = i === 0 ? 'scale(1.35, .65)' : i === 1 || i === 11 ? 'scale(.86, 1.16)' : 'scale(1)';
            frames.push({ transform: `translate(${x}px, ${y}px) ${shape}` });
        }
    }
    frames.push({ transform: `translate(${last.x}px, ${last.y}px) scale(1)` });
    dot.animate(frames, { duration: jumps * STEP, fill: 'both' });

    /* Ochilish: nuqta turgan joydan teshik kengayadi */
    const radius = Math.hypot(Math.max(last.x, innerWidth - last.x), Math.max(last.y, innerHeight - last.y));
    loader.style.setProperty('--x', `${last.x}px`);
    loader.style.setProperty('--y', `${last.y}px`);
    dot.animate([{ opacity: 1 }, { opacity: 0 }], { delay: openAt, duration: 120, fill: 'forwards' });
    const opening = loader.animate(
        [{ '--hole': '-2px' }, { '--hole': `${Math.ceil(radius) + 2}px` }],
        { delay: openAt, duration: OPEN, easing: 'cubic-bezier(.7, 0, .3, 1)', fill: 'forwards' }
    );

    const close = () => loader.remove();
    opening.finished.then(close, close);
    loader.addEventListener('pointerdown', close);
    addEventListener('keydown', close, { once: true });
})();
