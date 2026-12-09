<div>
    <form class="catalogue-filters" id="catalogue-filters" role="search" aria-label="Filtrar catálogo" wire:submit.prevent>
        <label class="search-field">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
            <span class="sr-only">Buscar producto</span>
            <input type="search" id="product-search" wire:model.live.debounce.300ms="buscar" placeholder="Buscar por pieza o referencia" autocomplete="off" maxlength="120">
        </label>
        <label class="select-field"><span>Sistema</span>
            <select id="system-filter" wire:model.live="sistema">
                <option value="">Todos los sistemas</option>
                @foreach ($sistemas as $opcion)
                    <option value="{{ $opcion->id }}">{{ $opcion->nombre }}</option>
                @endforeach
            </select>
        </label>
        <label class="select-field"><span>Marca</span>
            <select id="brand-filter" wire:model.live="marca">
                <option value="">Todas las marcas</option>
                @foreach ($marcas as $opcion)
                    <option value="{{ $opcion->id }}">{{ $opcion->nombre }}</option>
                @endforeach
            </select>
        </label>
        <label class="select-field"><span>OEM</span>
            <input type="text" id="oem-filter" wire:model.live.debounce.300ms="oem" placeholder="Escribe una referencia OEM" autocomplete="off" maxlength="50">
        </label>
    </form>

    <div class="catalogue-meta">
        <p id="results-count" role="status" aria-live="polite">{{ $productos->total() }} {{ $productos->total() === 1 ? 'producto' : 'productos' }}</p>
    </div>

    <div id="product-grid" class="product-grid" wire:loading.delay.class="esta-cargando" wire:loading.delay.attr="aria-busy" wire:target="buscar,sistema,marca,oem,gotoPage,previousPage,nextPage,limpiarFiltros">
        @foreach ($productos as $producto)
            <x-producto-card :producto="$producto->paraVista()" wire:key="catalogo-{{ $producto->id }}" />
        @endforeach
    </div>

    @if ($productos->isEmpty())
        <div id="empty-state" class="empty-state">
            @if ($hayFiltros)
                <h3>No hay coincidencias</h3>
                <p>Prueba con otro nombre o cambia los filtros.</p>
                <button id="reset-filters" type="button" class="text-button" wire:click="limpiarFiltros">Limpiar filtros</button>
            @else
                <h3>Catálogo en preparación</h3>
                <p>Pronto publicaremos nuestros repuestos.</p>
            @endif
        </div>
    @else
        <nav class="catalogue-pagination" id="catalogue-pagination" aria-label="Páginas del catálogo">
            <button type="button" wire:click="previousPage" aria-label="Página anterior" @disabled($productos->onFirstPage())>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg>
            </button>
            <div class="pagination-dots">
                @for ($pagina = 1; $pagina <= $productos->lastPage(); $pagina++)
                    <button type="button" class="pagination-dot" wire:key="pagina-{{ $pagina }}" wire:click="gotoPage({{ $pagina }})" aria-label="Página {{ $pagina }}" @if ($pagina === $productos->currentPage()) aria-current="page" @endif></button>
                @endfor
            </div>
            <button type="button" wire:click="nextPage" aria-label="Página siguiente" @disabled(! $productos->hasMorePages())>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
            </button>
        </nav>
    @endif
</div>
