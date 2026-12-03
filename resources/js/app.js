import './public-site';
import { createTruckExperience } from "./truck-realistic";

const $ = (selector) => document.querySelector(selector);
const stage = $("#truck-stage");
const reduceMotion = matchMedia("(prefers-reduced-motion: reduce)");
import catalog from '../data/catalog.json';
const { products } = catalog;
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
const brandFilter = $("#brand-filter");
[...new Set(products.map(product => product.brand))].sort((a,b)=>a.localeCompare(b)).forEach(brand => brandFilter.add(new Option(brand, brand)));
const pageSize = 6;
let currentPage = 1;
function renderProducts() {
    const query = $("#product-search")
        .value.normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase()
        .trim();
    const system = $("#system-filter").value,
        brand = $("#brand-filter").value,
        oem = $("#oem-filter").value.trim().toLowerCase();
    let filtered = products.filter(
        (p) =>
            (system === "all" || p.category === system) &&
            (brand === "all" || p.brand === brand) &&
            (!oem || String(p.oem || "").toLowerCase().includes(oem)) &&
            `${p.name} ${p.label} ${p.id} ${p.brand || ""} ${p.oem || ""}`
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "")
                .toLowerCase()
                .includes(query),
    );
    $("#results-count").textContent =
        `${filtered.length} ${filtered.length === 1 ? "producto" : "productos"}`;
    $("#empty-state").hidden = filtered.length !== 0;
    const pageCount = Math.ceil(filtered.length / pageSize);
    currentPage = Math.min(currentPage, Math.max(1, pageCount));
    const pagination = $("#catalogue-pagination");
    pagination.hidden = pageCount === 0;
    pagination.innerHTML = pageCount === 0 ? "" : `<button type="button" data-page="${currentPage - 1}" aria-label="Página anterior" ${currentPage === 1 ? "disabled" : ""}><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg></button><div class="pagination-dots">${Array.from({length: pageCount}, (_, index) => `<button type="button" class="pagination-dot" data-page="${index + 1}" aria-label="Página ${index + 1}" ${index + 1 === currentPage ? 'aria-current="page"' : ""}></button>`).join("")}</div><button type="button" data-page="${currentPage + 1}" aria-label="Página siguiente" ${currentPage === pageCount ? "disabled" : ""}><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>`;
    const grid = $('#product-grid');
    grid.replaceChildren(...filtered.slice((currentPage - 1) * pageSize, currentPage * pageSize).map(product => {
        const template = document.querySelector('template[data-product-template="' + product.id + '"]');
        return template.content.cloneNode(true);
    }));
}
renderProducts();
$("#catalogue-pagination").addEventListener("click", (event) => {
    const button = event.target.closest("[data-page]");
    if (!button || button.disabled) return;
    const focusedDot = button.classList.contains("pagination-dot");
    const direction = Number(button.dataset.page) > currentPage ? "siguiente" : "anterior";
    currentPage = Number(button.dataset.page);
    renderProducts();
    const focusTarget = focusedDot ? '[aria-current="page"]' : `[aria-label="Página ${direction}"]`;
    $("#catalogue-pagination").querySelector(focusTarget)?.focus({preventScroll: true});
    $("#catalogue-filters").scrollIntoView({behavior: reduceMotion.matches ? "instant" : "smooth", block: "start"});
});
function resetPageAndRender() { currentPage = 1; renderProducts(); }
$("#catalogue-filters").addEventListener("submit", (e) => e.preventDefault());
$("#product-search").addEventListener("input", resetPageAndRender);
$("#oem-filter").addEventListener("input", resetPageAndRender);
["#system-filter", "#brand-filter"].forEach((s) =>
    $(s).addEventListener("change", resetPageAndRender),
);
$("#reset-filters").addEventListener("click", () => {
    $("#catalogue-filters").reset();
    resetPageAndRender();
    $("#product-search").focus();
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

const sharedProductSearch = new URLSearchParams(location.search).get('pieza');
if (sharedProductSearch) {
    document.querySelector('#product-search').value = sharedProductSearch.slice(0, 120);
    resetPageAndRender();
}
