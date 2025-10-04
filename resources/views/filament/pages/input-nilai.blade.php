<x-filament::page>

<div class="mb-4 p-4 bg-gray-100 rounded">
    <p class="text-sm text-gray-700">
        <strong>Dosen:</strong> {{ $this->namaDosen ?? 'Tidak diketahui' }}<br>
    </p>
</div>

    {{ $this->form }}

    <div class="mt-4">
        <x-filament::button wire:click="submit">
            Simpan Nilai
        </x-filament::button>
    </div>
</x-filament::page>
