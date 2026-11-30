@if (! empty($mobileNavId))
    <header class="md:hidden bg-surface-container-lowest px-margin-mobile py-3">
        <button type="button" class="text-on-surface-variant" onclick="document.getElementById('{{ $mobileNavId }}').classList.toggle('hidden')" aria-label="Menu">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </header>
@endif
