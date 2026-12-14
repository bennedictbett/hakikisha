<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-extrabold leading-tight text-gray-900">{{ $layout['title'] }}</h2>
        <p class="text-xs text-gray-600">{{ $layout['subtitle'] }}</p>
    </x-slot>

    <div class="flex flex-col gap-6 p-4 sm:p-6">
        @if ($actions !== [])
            <div class="flex flex-wrap gap-2">
                @foreach ($actions as $action)
                    <a href="{{ route($action['route']) }}" wire:navigate class="rounded-md bg-brand-700 px-4 py-2 text-xs font-bold uppercase tracking-wide text-white hover:bg-brand-600">
                        {{ $action['label'] }}
                    </a>
                @endforeach
            </div>
        @endif

        <section class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">
            @foreach ($layout['kpis'] as $kpi)
                <div class="rounded-lg bg-white p-4 shadow-sm">
                    <p class="text-[10px] font-extrabold uppercase tracking-wide text-gray-500">{{ $kpi['label'] }}</p>
                    <p class="mt-2 text-2xl font-extrabold text-gray-900">
                        {{ isset($kpi['metric']) ? number_format($metrics[$kpi['metric']]) : '—' }}
                    </p>
                </div>
            @endforeach
        </section>

        <section class="grid gap-6 xl:grid-cols-2">
            @foreach ($layout['panels'] as $panel)
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-4 py-3">
                        <h3 class="text-lg font-bold leading-snug text-gray-900">{{ $panel['title'] }}</h3>
                        <p class="text-xs leading-relaxed text-gray-700">{{ $panel['description'] }}</p>
                    </div>

                    @if ($panel['chart'] ?? false)
                        <div class="flex h-48 items-center justify-center bg-gray-50 text-xs text-gray-500">
                            {{ __('Chart appears once loan data is available.') }}
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left text-xs">
                                <thead class="bg-gray-50 text-[10px] font-extrabold uppercase tracking-wide text-gray-500">
                                    <tr>
                                        @foreach ($panel['columns'] as $column)
                                            <th class="whitespace-nowrap px-4 py-2">{{ $column }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="{{ count($panel['columns']) }}" class="px-4 py-8 text-center text-gray-500">{{ __('No data yet.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @endforeach
        </section>
    </div>
</x-app-layout>
