import './public-site';
import { createTruckExperience } from "./truck-realistic";

const $ = (selector) => document.querySelector(selector);
const stage = $("#truck-stage");
const reduceMotion = matchMedia("(prefers-reduced-motion: reduce)");
import {products, newProducts, allProducts} from './catalog-data';
const arrow =
    '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M5 5h14v14"/></svg>';
// Accessible fallback illustrations keep the catalogue usable without WebGL.
function fallbackImage(kind) {
    const markup =
        kind === "brake" || kind === "clutch"
            ? '<ellipse cx="200" cy="152" rx="100" ry="85" fill="url(#metal)"/><ellipse cx="200" cy="152" rx="45" ry="38" fill="#34465a"/><ellipse cx="200" cy="152" rx="23" ry="19" fill="#edf1f6"/>'
            : kind === "filter"
              ? '<rect x="132" y="65" width="136" height="180" rx="20" fill="#db9d4a"/><path d="M146 75v160m12-160v160m12-160v160m12-160v160m12-160v160m12-160v160m12-160v160m12-160v160m12-160v160" stroke="#9a5d28" stroke-width="4"/><ellipse cx="200" cy="70" rx="68" ry="20" fill="#283442"/><ellipse cx="200" cy="240" rx="68" ry="20" fill="#283442"/>'
              : '<g transform="rotate(30 200 150)"><rect x="185" y="40" width="30" height="100" rx="10" fill="url(#metal)"/><rect x="168" y="122" width="64" height="130" rx="16" fill="#24364d"/><path d="m165 135 70 20-70 20 70 20-70 20 70 20" fill="none" stroke="#ff7b22" stroke-width="9"/></g>';
    return (
        "data:image/svg+xml;charset=utf-8," +
        encodeURIComponent(
            `<svg xmlns="http://www.w3.org/2000/svg" width="400" height="310" viewBox="0 0 400 310"><defs><linearGradient id="metal"><stop stop-color="#63768a"/><stop offset=".4" stop-color="#e8edf2"/><stop offset="1" stop-color="#8d9cae"/></linearGradient></defs>${markup}</svg>`,
        )
    );
}
const images = Object.fromEntries(
    allProducts.map((product) => [
        product.model,
        "/images/catalog/" + product.model + ".jpg",
    ]),
);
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
    const browsingCatalogue = query.length > 0 || system !== "all" || brand !== "all" || oem.length > 0;
    const source = browsingCatalogue ? products : newProducts;
    $("#catalogue-list-title").textContent = browsingCatalogue ? "Resultados del catálogo" : "Novedades para tu flota";
    $("#product-grid").dataset.mode = browsingCatalogue ? "catalogue" : "new";
    let filtered = source.filter(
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

const menu = $("#main-menu");
menu.querySelectorAll("a").forEach(link => link.addEventListener("click", event => {
    const href = link.getAttribute("href");
    if (!href.startsWith("#")) return;
    event.preventDefault();
    const target = $(href);
    target?.scrollIntoView({behavior: reduceMotion.matches ? "instant" : "smooth"});
}));
$('#product-grid').addEventListener('click',event=>{const button=event.target.closest('[data-product]');if(button)location.assign('/producto?producto='+encodeURIComponent(button.dataset.product));});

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
