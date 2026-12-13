<x-filament-panels::page>
    <link rel="stylesheet" href="{{ \App\Support\Huruf::urlDaftar() }}">

    <x-filament-panels::form wire:submit="save">
        {{ $this->form }}

        <x-filament-panels::form.actions :actions="$this->getFormActions()" />
    </x-filament-panels::form>
</x-filament-panels::page>
