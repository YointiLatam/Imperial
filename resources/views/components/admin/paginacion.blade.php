@props(['paginador', 'nombre', 'vacio' => null])

<div class="users-table-footer">
    <p id="users-count" role="status">
        @if ($paginador->total())
            Mostrando {{ $paginador->firstItem() }}–{{ $paginador->lastItem() }} de {{ $paginador->total() }} {{ $nombre }}
        @else
            {{ $vacio ?? "No hay {$nombre} registrados" }}
        @endif
    </p>
    <nav id="users-pagination" aria-label="Páginas de {{ $nombre }}">
        <button type="button" wire:click="previousPage" aria-label="Página anterior" @disabled($paginador->onFirstPage())>‹</button>
        @for ($pagina = 1; $pagina <= $paginador->lastPage(); $pagina++)
            <button type="button" wire:click="gotoPage({{ $pagina }})" aria-label="Página {{ $pagina }}" @if ($pagina === $paginador->currentPage()) aria-current="page" @endif>{{ $pagina }}</button>
        @endfor
        <button type="button" wire:click="nextPage" aria-label="Página siguiente" @disabled(! $paginador->hasMorePages())>›</button>
    </nav>
</div>
