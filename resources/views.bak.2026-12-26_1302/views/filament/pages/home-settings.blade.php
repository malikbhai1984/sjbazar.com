<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}
        <div style="margin-top:1.5rem">
            <x-filament::button type="submit">Save</x-filament::button>
        </div>
    </form>
    <div x-data="{ w: '100%', k: 0 }" x-on:home-saved.window="k++" style="margin-top:2rem">
        <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:8px">
            <b>Live preview (Save karte hi badal jata hai):</b>
            <x-filament::button type="button" size="sm" color="gray" x-on:click="w='375px'">Phone</x-filament::button>
            <x-filament::button type="button" size="sm" color="gray" x-on:click="w='768px'">Tablet</x-filament::button>
            <x-filament::button type="button" size="sm" color="gray" x-on:click="w='100%'">Computer</x-filament::button>
            <x-filament::button type="button" size="sm" color="gray" x-on:click="k++">Refresh</x-filament::button>
        </div>
        <div style="overflow:auto;border:1px solid #cbd5e1;border-radius:8px;background:#fff">
            <iframe :key="k" src="{{ url('/') }}" :style="{ width: w, height: '720px', border: 0, display: 'block', margin: '0 auto' }"></iframe>
        </div>
    </div>
</x-filament-panels::page>