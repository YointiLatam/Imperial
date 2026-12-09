{{-- Pestañas "Activos / Papelera" de un listado con borrado lógico. El componente Livewire define mostrar(). --}}
@props(['papelera', 'eliminados', 'nombre'])

<nav class="admin-tabs" aria-label="Ver {{ $nombre }}">
    <button type="button" wire:click="mostrar('')" @if (! $papelera) aria-current="page" @endif>Activos</button>
    <button type="button" wire:click="mostrar('eliminados')" @if ($papelera) aria-current="page" @endif>
        Papelera @if ($eliminados) <span class="admin-tabs-count">{{ $eliminados }}</span> @endif
    </button>
</nav>
