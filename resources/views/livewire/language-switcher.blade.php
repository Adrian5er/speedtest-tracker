<div>
    <x-filament::dropdown placement="bottom-end">
        <x-slot name="trigger">
            <button
                type="button"
                class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-800"
                title="{{ __('general.language') }}"
            >
                <x-tabler-language class="w-5 h-5 text-gray-500 dark:text-gray-400" />
            </button>
        </x-slot>

        <x-filament::dropdown.list>
            @foreach(['en' => 'English', 'de_DE' => 'Deutsch', 'es_ES' => 'Español', 'fr_FR' => 'Français', 'nl_NL' => 'Nederlands', 'pl_PL' => 'Polski', 'pt_BR' => 'Português'] as $code => $name)
                <x-filament::dropdown.list.item
                    wire:click="changeLocale('{{ $code }}')"
                    :icon="$currentLocale === $code ? 'heroicon-m-check' : null"
                >
                    {{ $name }}
                </x-filament::dropdown.list.item>
            @endforeach
        </x-filament::dropdown.list>
    </x-filament::dropdown>
</div>
