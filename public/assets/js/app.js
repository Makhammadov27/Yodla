'use strict';

/* Sahifalararo silliq o'tish: brauzer uni bekor qilsa (masalan, tez bosilganda), konsolga xato chiqmasin */
for (const name of ['pageswap', 'pagereveal']) {
    addEventListener(name, event => {
        const transition = event.viewTransition;
        transition?.ready.catch(() => {});
        transition?.finished.catch(() => {});
    });
}

/* Yodla: sahifalar JavaScriptsiz ham ishlaydi, bu fayl ularni qulaylashtiradi. */

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

/* 1. Forma qiymatlarini tekshirish. Asosiy nazorat baribir serverda. */
const FILE_LIMITS = { jpg: 2, jpeg: 2, png: 2, webp: 2, pdf: 5, mp4: 20 };

function problemOf(field) {
    const value = field.type === 'password' ? field.value : field.value.trim();

    if (field.required && !value) return field.type === 'file' ? 'Fayl tanlang.' : 'Bu maydonni to‘ldiring.';
    if (!value) return '';
    if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return 'Email manzilini to‘liq yozing, masalan: ism@sayt.uz';
    if (field.minLength > 0 && value.length < field.minLength) return `Kamida ${field.minLength} ta belgi kerak.`;
    if (field.type === 'number' && (!/^\d+$/.test(value) || +value < +field.min || +value > +field.max)) return `${field.min} dan ${field.max} gacha butun son yozing.`;
    if ('password' in field.dataset && !(/\p{L}/u.test(value) && /\d/.test(value))) return 'Parolda harf ham, raqam ham bo‘lsin.';
    if (field.dataset.match && value !== document.getElementById(field.dataset.match).value) return 'Parollar bir xil emas.';
    if ('file' in field.dataset && field.files.length) {
        const file = field.files[0];
        const extension = file.name.split('.').pop().toLowerCase();
        if (!field.accept.split(',').includes('.' + extension)) return 'Bu turdagi faylni yuklab bo‘lmaydi.';
        if (file.size > FILE_LIMITS[extension] * 1048576) return `Fayl ${FILE_LIMITS[extension]} MB dan oshmasligi kerak.`;
    }
    return '';
}

function showProblem(field) {
    const problem = problemOf(field);
    const box = field.closest('.field');
    let note = $('.field-error', box);

    if (problem) {
        if (!note) {
            note = document.createElement('p');
            note.className = 'field-error';
            note.id = field.id + '-error';
            box.append(note);
        }
        note.textContent = problem;
        field.setAttribute('aria-invalid', 'true');
        field.setAttribute('aria-describedby', note.id);
    } else {
        note?.remove();
        field.removeAttribute('aria-invalid');
        field.removeAttribute('aria-describedby');
    }
    return !problem;
}

$$('form[data-validate]').forEach((form) => {
    form.noValidate = true;
    const fields = $$('.field input, .field select, .field textarea', form);

    fields.forEach((field) => {
        field.addEventListener('change', () => showProblem(field));
        field.addEventListener('input', () => field.hasAttribute('aria-invalid') && showProblem(field));
    });
    form.addEventListener('submit', (event) => {
        const wrong = fields.filter((field) => !showProblem(field));
        if (wrong.length) {
            event.preventDefault();
            wrong[0].focus();
        }
    });
});

/* 2. Jonli qidiruv va filtrlar: natijalar sahifa yangilanmasdan almashadi. */
$$('form[data-live]').forEach((form) => {
    let timer;
    let request;

    $$('.live-hide', form).forEach((button) => { button.hidden = true; });

    async function load(address, push = true) {
        request?.abort();
        request = new AbortController();
        const results = $('#results');
        results.classList.add('is-loading');
        try {
            const response = await fetch(address, { signal: request.signal });
            if (!response.ok || response.redirected) throw new Error(String(response.status));
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            results.innerHTML = $('#results', page).innerHTML;
            if (push) history.replaceState(null, '', address);
            results.classList.remove('is-loading');
        } catch (error) {
            if (error.name !== 'AbortError') location.assign(address);
        }
    }

    const address = () => {
        const params = new URLSearchParams([...new FormData(form)].filter(([, value]) => value !== ''));
        return form.action + (params.size ? '?' + params : '');
    };

    form.addEventListener('submit', (event) => { event.preventDefault(); clearTimeout(timer); load(address()); });
    form.addEventListener('input', (event) => {
        clearTimeout(timer);
        timer = setTimeout(() => load(address()), event.target.type === 'search' ? 250 : 0);
    });

    $('#results').addEventListener('click', (event) => {
        const link = event.target.closest('thead a, .pagination a');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey) return;
        event.preventDefault();
        const params = new URL(link.href).searchParams;
        for (const name of ['sort', 'dir']) {
            if (form.elements[name] && params.has(name)) form.elements[name].value = params.get(name);
        }
        load(link.href).then(() => {
            if (link.closest('.pagination')) $('#results').scrollIntoView({ block: 'start' });
        });
    });
});

/* 3. Takrorlash sanasini hisoblash (SM-2): app/Models/Review.php dagi qoidaning o‘zi. */
function nextReview(state, quality) {
    const next = { ...state };
    if (quality < 3) {
        next.repetitions = 0;
        next.interval = 1;
    } else {
        next.repetitions += 1;
        next.interval = next.repetitions === 1 ? 1 : next.repetitions === 2 ? 6 : Math.round(Math.max(1, state.interval) * state.ease);
    }
    const gap = 5 - quality;
    next.ease = Math.round(Math.min(5, Math.max(1.3, state.ease + 0.1 - gap * (0.08 + gap * 0.02))) * 100) / 100;
    next.interval = Math.min(next.interval, 365);
    return next;
}

const memory = $('[data-memory]');
if (memory) {
    const svg = $('.memory-curve', memory);
    const note = $('[data-memory-note]', memory);
    const months = ['yanvar', 'fevral', 'mart', 'aprel', 'may', 'iyun', 'iyul', 'avgust', 'sentabr', 'oktabr', 'noyabr', 'dekabr'];
    const START = { repetitions: 0, interval: 0, ease: 2.5 };
    let state = START;
    let intervals = [];

    // Har bir kesma — ikki takrorlash orasi. Eslash ehtimoli 100% dan pastga tushadi, takrorlash uni qaytaradi.
    function draw() {
        const top = 22, bottom = 134, left = 14, right = 466;
        const shown = intervals.length ? intervals : [1, 6, 15, 38];
        const weights = shown.map((days) => Math.sqrt(days) + 0.8);
        const unit = (right - left) / weights.reduce((a, b) => a + b, 0);
        const fall = (x0, x1, depth) => {
            let path = '';
            for (let i = 0; i <= 16; i++) {
                const t = i / 16;
                path += `${i ? 'L' : 'M'}${(x0 + (x1 - x0) * t).toFixed(1)} ${(top + (bottom - top) * depth * (1 - Math.exp(-2.2 * t)) / 0.889).toFixed(1)}`;
            }
            return path;
        };
        let x = left, kept = '', marks = '';
        shown.forEach((days, index) => {
            const end = x + weights[index] * unit;
            kept += fall(x, end, 0.42) + `L${end.toFixed(1)} ${top}`;
            marks += `<circle cx="${end.toFixed(1)}" cy="${top}" r="7"/><text x="${Math.min(end, 446).toFixed(1)}" y="158">${days} kun</text>`;
            x = end;
        });
        svg.innerHTML = `<path class="base" d="M${left} ${bottom + 4}H${right}"/><path class="lost" d="${fall(left, right, 1)}"/><path class="kept" d="${kept}"/>${marks}`;
    }

    $('.memory-buttons', memory).hidden = false;
    note.textContent = 'Bu so‘zni bilarmidingiz? Javob bering, keyingi sanani hisoblaymiz.';
    memory.addEventListener('click', (event) => {
        const button = event.target.closest('[data-quality]');
        if (!button) return;
        if (intervals.length === 5) { state = START; intervals = []; }
        state = nextReview(state, Number(button.dataset.quality));
        intervals.push(state.interval);
        const passed = intervals.reduce((a, b) => a + b, 0);
        const date = new Date();
        date.setDate(date.getDate() + passed);
        note.textContent = `Keyingi takrorlash ${state.interval === 1 ? '1 kundan' : state.interval + ' kundan'} keyin: ${date.getDate()}-${months[date.getMonth()]}. O‘sha kuni yana javob berasiz.`;
        draw();
    });
    draw();
}

/* 4. Mashq: klaviatura va takroriy yuborishdan saqlanish. */
const play = $('[data-play]');
if (play) {
    const reveal = $('.reveal', play);
    $('.keys', play).hidden = !matchMedia('(hover: hover)').matches;

    document.addEventListener('keydown', (event) => {
        if (event.target.matches('input, button, summary, a') && !/^[1-4]$/.test(event.key)) return;
        if (event.target.matches('input') || event.ctrlKey || event.metaKey || event.altKey || $('dialog[open]')) return;
        if (reveal && !reveal.open && (event.key === ' ' || event.key === 'Enter')) {
            event.preventDefault();
            reveal.open = true;
        } else if (/^[1-4]$/.test(event.key) && (!reveal || reveal.open)) {
            $$('.ratings button, .choices button', play)[event.key - 1]?.click();
        }
    });
}
$$('form[data-once]').forEach((form) => form.addEventListener('submit', (event) => {
    if (form.classList.contains('is-sending')) event.preventDefault();
    form.classList.add('is-sending');
}));
addEventListener('pageshow', () => $$('.is-sending').forEach((form) => form.classList.remove('is-sending')));

/* 5. Talaffuz: brauzerning o‘z ovozi. Kerakli tilda ovoz bo‘lmasa, tugma ko‘rinmaydi. */
if ('speechSynthesis' in window) {
    const refresh = () => {
        const voices = speechSynthesis.getVoices();
        $$('[data-speak]').forEach((button) => {
            button.hidden = !voices.some((voice) => voice.lang.slice(0, 2).toLowerCase() === button.dataset.lang.slice(0, 2));
        });
    };
    refresh();
    speechSynthesis.addEventListener?.('voiceschanged', refresh);
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-speak]');
        if (!button) return;
        const speech = new SpeechSynthesisUtterance(button.dataset.speak);
        speech.lang = button.dataset.lang;
        speech.rate = 0.9;
        speechSynthesis.cancel();
        speechSynthesis.speak(speech);
    });
}

/* 6. O‘chirishdan oldin tasdiqlash. */
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!form.dataset.confirm || form.dataset.confirmed) return;
    event.preventDefault();

    const dialog = document.createElement('dialog');
    const text = document.createElement('p');
    const actions = document.createElement('div');
    const cancel = document.createElement('button');
    const accept = document.createElement('button');
    text.textContent = form.dataset.confirm;
    text.id = 'confirm-text';
    dialog.setAttribute('aria-labelledby', text.id);
    actions.className = 'actions';
    cancel.className = 'btn';
    cancel.textContent = 'Bekor qilish';
    accept.className = 'btn btn-danger';
    accept.textContent = 'Ha, davom etish';
    actions.append(cancel, accept);
    dialog.append(text, actions);
    document.body.append(dialog);
    cancel.addEventListener('click', () => dialog.close());
    accept.addEventListener('click', () => { form.dataset.confirmed = '1'; form.submit(); });
    dialog.addEventListener('close', () => dialog.remove());
    dialog.showModal();
});

/* 7. Hisob menyusi tashqariga bosilganda yoki Esc bilan yopiladi. */
const menu = $('.menu');
if (menu) {
    document.addEventListener('click', (event) => { if (!menu.contains(event.target)) menu.open = false; });
    menu.addEventListener('keydown', (event) => { if (event.key === 'Escape') { menu.open = false; $('summary', menu).focus(); } });
}
