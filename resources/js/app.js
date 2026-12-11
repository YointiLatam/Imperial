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
// Carrusel de la portada: cambia cada 6 s con un fundido. Solo se descarga la foto
// visible y la siguiente; se puede pausar (y no rota si el sistema pide menos movimiento).
const slides = [...document.querySelectorAll(".hero-slide")];
const dots = [...document.querySelectorAll(".hero-puntos [data-slide]")];
const motionButton = $("#motion-control");
if (slides.length > 1) {
    const reduceMotion = matchMedia("(prefers-reduced-motion: reduce)");
    let current = 0, timer = 0, paused = reduceMotion.matches;
    const load = (i) => {
        const slide = slides[i];
        if (slide.dataset.src) {
            slide.src = slide.dataset.src;
            delete slide.dataset.src;
        }
    };
    const schedule = () => {
        clearTimeout(timer);
        if (paused || document.hidden) return;
        load((current + 1) % slides.length);
        timer = setTimeout(() => show((current + 1) % slides.length), 6000);
    };
    async function show(index) {
        clearTimeout(timer);
        load(index);
        try { await slides[index].decode(); } catch {}
        slides[current].classList.remove("is-active");
        current = index;
        slides[current].classList.add("is-active");
        dots.forEach((dot, i) => dot.setAttribute("aria-pressed", String(i === current)));
        schedule();
    }
    const updateButton = () => {
        motionButton.setAttribute("aria-pressed", String(paused));
        motionButton.textContent = paused ? "Reanudar carrusel" : "Pausar carrusel";
    };
    dots.forEach((dot, i) => dot.addEventListener("click", () => show(i)));
    motionButton.addEventListener("click", () => { paused = !paused; updateButton(); schedule(); });
    reduceMotion.addEventListener("change", (event) => { paused = event.matches; updateButton(); schedule(); });
    document.addEventListener("visibilitychange", schedule);
    updateButton();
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
