import './avisos';
import './public-site';
import { createTruckExperience } from "./truck-realistic";

const $ = (selector) => document.querySelector(selector);
const stage = $("#truck-stage");
const reduceMotion = matchMedia("(prefers-reduced-motion: reduce)");
const scene = createTruckExperience(stage, {
    onReady() {
        $(".scene-loading")?.remove();
        scheduleScroll();
    },
    onFallback() {
        const loading = $(".scene-loading");
        if (!loading) return;
        loading.classList.add("failed");
        loading.textContent =
            "La escena 3D no está disponible en este navegador. Puedes explorar el catálogo con normalidad.";
        $(".experience").style.height = "100svh";
        $("#motion-control").hidden = true;
    },
});
let scrollFrame = 0,
    paused = reduceMotion.matches;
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
    const heroProgress = paused ? 0 : progress;
    const interactive = progress <= 0.4;
    if (heroProgress !== lastHeroProgress) {
        heroSection.style.setProperty("--progress", heroProgress);
        scene.update(heroProgress);
        lastHeroProgress = heroProgress;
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
function updateMotion() {
    scene.setPaused(paused);
    $("#motion-control").setAttribute("aria-pressed", String(paused));
    $("#motion-control").textContent = paused
        ? "Activar animación"
        : "Pausar animación";
    scheduleScroll();
}
$("#motion-control").addEventListener("click", () => {
    paused = !paused;
    updateMotion();
});
reduceMotion.addEventListener("change", (e) => {
    paused = e.matches;
    updateMotion();
});
updateMotion();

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
