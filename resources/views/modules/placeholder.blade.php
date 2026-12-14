<x-app-layout>
    <x-slot name="header">
        <p class="text-[10px] font-extrabold uppercase tracking-wide text-brand-700">{{ $module }}</p>
        <h2 class="text-2xl font-extrabold leading-tight text-gray-900">{{ $feature }}</h2>
    </x-slot>

    <div class="p-4 sm:p-6">
        <div class="rounded-lg border-2 border-dashed border-gray-300 bg-white px-6 py-16 text-center">
            <h3 class="text-lg font-bold text-gray-900">{{ __('Not built yet') }}</h3>
            <p class="mx-auto mt-2 max-w-md text-xs leading-relaxed text-gray-700">
                {{ __('Your role has access to this page. It will be filled in when the :module module is developed.', ['module' => $module]) }}
            </p>
        </div>
    </div>
</x-app-layout>
