import './avisos';
import './public-site';

const $ = (selector) => document.querySelector(selector);
let scrollFrame = 0;
const heroSection = $(".experience");
const heroCopy = $(".hero-copy");
const siteHeader = $("#site-header");
const catalogueSection = $("#catalogo");
const brandsSection = $("#marcas");
const contactSection = $("#contacto");
let lastHeroProgress = -1;
let lastHeaderTheme;
let lastPastHero;
let lastHeroInteractive;
function updateScroll() {
    scrollFrame = 0;
    // Read geometry before writing styles, and stop updating the hero below it.
    const heroBounds = heroSection.getBoundingClientRect();
    const pastHero = heroBounds.bottom <= 0;
    if (pastHero !== lastPastHero) {
        siteHeader.classList.toggle("past-hero", pastHero);
        lastPastHero = pastHero;
    }
    const range = heroBounds.height * 0.6;
    const progress = range > 0 ? Math.min(1, Math.max(0, -heroBounds.top / range)) : 0;
    const onLight = catalogueSection.getBoundingClientRect().top < 82 &&
        (brandsSection.getBoundingClientRect().top > 82 || contactSection.getBoundingClientRect().top <= 82);
    const interactive = progress <= 0.4;
    if (progress !== lastHeroProgress) {
        heroSection.style.setProperty("--progress", progress);
        lastHeroProgress = progress;
    }
    if (onLight !== lastHeaderTheme) {
        siteHeader.classList.toggle("on-light", onLight);
        lastHeaderTheme = onLight;
    }
    if (interactive !== lastHeroInteractive) {
        heroCopy.style.pointerEvents = interactive ? "auto" : "none";
        lastHeroInteractive = interactive;
    }
}
function scheduleScroll() {
    if (!scrollFrame) scrollFrame = requestAnimationFrame(updateScroll);
}
addEventListener("scroll", scheduleScroll, { passive: true });
addEventListener("resize", scheduleScroll);
addEventListener("pageshow", scheduleScroll);
addEventListener("load", scheduleScroll, {once: true});
document.fonts.ready.then(scheduleScroll);
document.addEventListener("visibilitychange", () => {
    if (!document.hidden) scheduleScroll();
});
updateScroll();
// Carrusel de la portada: cambia cada 6 s con fundido y zoom lento. Solo se descarga
// la foto visible y la siguiente. Flechas e indicadores con progreso; se detiene
// mientras el cursor o el foco están en los controles, y no rota sola si el
// sistema pide menos movimiento.
const slides = [...document.querySelectorAll(".hero-slide")];
if (slides.length) {
    // Repite la entrada de la primera foto para que también haga el fundido y el zoom.
    slides[0].classList.remove("is-active");
    void slides[0].offsetWidth;
    slides[0].classList.add("is-active");
}
if (slides.length > 1) {
    const dots = [...document.querySelectorAll(".hero-puntos [data-slide]")];
    const controls = $(".hero-controles");
    const reduceMotion = matchMedia("(prefers-reduced-motion: reduce)");
    let current = 0, timer = 0, request = 0, hold = false;
    const load = (i) => {
        const slide = slides[i];
        if (slide.dataset.src) {
            slide.src = slide.dataset.src;
            delete slide.dataset.src;
        }
    };
    const schedule = () => {
        clearTimeout(timer);
        dots.forEach((dot) => dot.classList.remove("is-timing"));
        if (hold || reduceMotion.matches || document.hidden) return;
        void dots[current].offsetWidth;
        dots[current].classList.add("is-timing");
        load((current + 1) % slides.length);
        timer = setTimeout(() => show(current + 1), 6000);
    };
    async function show(index) {
        index = (index + slides.length) % slides.length;
        clearTimeout(timer);
        const mine = ++request;
        load(index);
        try { await slides[index].decode(); } catch {}
        if (mine !== request || index === current) return schedule();
        slides[current].classList.remove("is-active");
        current = index;
        slides[current].classList.add("is-active");
        dots.forEach((dot, i) => dot.setAttribute("aria-pressed", String(i === current)));
        schedule();
    }
    const setHold = (value) => { hold = value; schedule(); };
    dots.forEach((dot, i) => dot.addEventListener("click", () => show(i)));
    $('[data-hero="anterior"]').addEventListener("click", () => show(current - 1));
    $('[data-hero="siguiente"]').addEventListener("click", () => show(current + 1));
    controls.addEventListener("mouseenter", () => setHold(true));
    controls.addEventListener("mouseleave", () => setHold(false));
    controls.addEventListener("focusin", () => setHold(true));
    controls.addEventListener("focusout", (event) => { if (!controls.contains(event.relatedTarget)) setHold(false); });
    reduceMotion.addEventListener("change", schedule);
    document.addEventListener("visibilitychange", schedule);
    schedule();
}

const revealElements = document.querySelectorAll("[data-reveal]");
const revealObserver = new IntersectionObserver((entries) => {
    for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        entry.target.classList.add("is-visible");
        revealObserver.unobserve(entry.target);
    }
}, {threshold: 0.12});
revealElements.forEach(element => revealObserver.observe(element));

// One expanded system at a time; pointer, keyboard and touch share the same state.
const systemPanels = [...document.querySelectorAll('.system-panel')];
function openSystem(panel) {
    systemPanels.forEach(item => {
        const active = item === panel;
        item.classList.toggle('is-open', active);
        item.querySelector('.system-toggle').setAttribute('aria-expanded', String(active));
        item.querySelector('.system-detail').hidden = !active;
    });
}
systemPanels.forEach(panel => {
    panel.addEventListener('pointermove', event => {
        if (event.pointerType === 'mouse' && (event.movementX || event.movementY) && !panel.classList.contains('is-open')) openSystem(panel);
    });
    panel.querySelector('.system-toggle').addEventListener('click', event => {
        if (event.detail === 0 || !matchMedia('(hover:hover)').matches) openSystem(panel.classList.contains('is-open') ? null : panel);
        else openSystem(panel);
    });
    panel.addEventListener('keydown', event => { if (event.key === 'Escape') openSystem(null); });
});
document.querySelector('.system-panels').addEventListener('pointerleave', event => { if (event.pointerType === 'mouse') openSystem(null); });

// Visión y Misión: con mouse giran al pasar el cursor (CSS). En pantallas táctiles
// se giran al tocarlas, y con teclado al enfocarlas (Enter o espacio también giran).
document.querySelectorAll('.about-tarjeta').forEach(tarjeta => {
    const girar = () => tarjeta.classList.toggle('is-girada');
    tarjeta.addEventListener('click', () => { if (!matchMedia('(hover:hover)').matches) girar(); });
    tarjeta.addEventListener('keydown', event => {
        if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); girar(); }
    });
});

// En celular los sistemas van en una fila que se desliza hacia el costado y el
// navegador no descarga las imágenes que quedan fuera de la pantalla hasta que
// se desliza. Al acercarse a la sección se piden todas, para que no aparezcan
// en blanco con una conexión lenta.
const systemsSection = document.querySelector('.systems-section');
if (systemsSection && 'IntersectionObserver' in window) {
    const preload = new IntersectionObserver(entries => {
        if (!entries.some(entry => entry.isIntersecting)) return;
        systemsSection.querySelectorAll('img[loading="lazy"]').forEach(img => { img.loading = 'eager'; });
        preload.disconnect();
    }, { rootMargin: '800px 0px' });
    preload.observe(systemsSection);
}

// Flechas de la fila de sistemas (solo visibles en pantallas angostas): avanzan
// o retroceden lo que ocupan dos tarjetas y se apagan en los extremos.
const systemRow = document.querySelector('.system-panels');
const systemArrows = document.querySelectorAll('[data-sistemas]');
if (systemRow && systemArrows.length) {
    const updateArrows = () => {
        const max = systemRow.scrollWidth - systemRow.clientWidth - 4;
        systemArrows.forEach(button => {
            button.disabled = button.dataset.sistemas === 'anterior' ? systemRow.scrollLeft <= 4 : systemRow.scrollLeft >= max;
        });
    };
    systemArrows.forEach(button => button.addEventListener('click', () => {
        const step = (systemRow.querySelector('.system-panel')?.offsetWidth ?? 155) * 2;
        systemRow.scrollBy({ left: button.dataset.sistemas === 'anterior' ? -step : step, behavior: 'smooth' });
    }));
    systemRow.addEventListener('scroll', updateArrows, { passive: true });
    addEventListener('resize', updateArrows);
    updateArrows();
}
