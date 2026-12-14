<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }

    /**
     * Sidebar sections the user holds at least one routable permission for.
     *
     * @return array{modules: array<string, array{label: string, icon: string, items: array<string, array{label: string, route: string}>}>}
     */
    public function with(): array
    {
        $user = auth()->user();

        $modules = collect(config('modules'))
            ->map(fn (array $module) => [
                'label' => $module['label'],
                'icon' => $module['icon'],
                'items' => collect($module['features'])
                    ->filter(fn (array $feature, string $permission) => isset($feature['route']) && $user->can($permission))
                    ->all(),
            ])
            ->filter(fn (array $module) => $module['items'] !== [])
            ->all();

        return ['modules' => $modules];
    }
}; ?>

<div class="lg:w-64 lg:shrink-0">
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-gray-900/50 lg:hidden" @click="sidebarOpen = false" style="display: none;"></div>

    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-brand-950 text-brand-100 transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
    >
        <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
            <x-application-logo class="h-9 w-9 fill-current text-brand-300" />
            <div class="min-w-0">
                <p class="truncate text-sm font-extrabold uppercase tracking-wide text-white">{{ auth()->user()->company?->name ?? config('app.name') }}</p>
                <p class="truncate text-xs text-brand-300">{{ auth()->user()->company?->tagline }}</p>
            </div>
        </a>

        <nav class="flex-1 overflow-y-auto px-3 py-4">
            <ul class="flex flex-col gap-1">
                @foreach ($modules as $key => $module)
                    @php($isCurrent = collect($module['items'])->contains(fn ($item) => request()->routeIs($item['route'])))
                    <li x-data="{ open: @js($isCurrent) }">
                        <button type="button" @click="open = ! open" class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-left text-[11px] font-bold uppercase tracking-wide hover:bg-white/5 {{ $isCurrent ? 'text-white' : 'text-brand-200' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $module['icon'] }}" /></svg>
                            <span class="flex-1">{{ $module['label'] }}</span>
                            <svg :class="open && 'rotate-90'" class="h-4 w-4 shrink-0 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                        </button>

                        <ul x-show="open" x-transition class="mt-1 flex flex-col gap-0.5 pl-11" @if (! $isCurrent) style="display: none;" @endif>
                            @foreach ($module['items'] as $item)
                                <li>
                                    <a href="{{ route($item['route']) }}" wire:navigate
                                       class="block rounded-md px-3 py-1.5 text-sm {{ request()->routeIs($item['route']) ? 'bg-brand-700 font-bold text-white' : 'text-brand-200 hover:bg-white/5 hover:text-white' }}">
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="border-t border-white/10 px-5 py-4">
            <p class="truncate text-sm font-bold text-white" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></p>
            <p class="truncate text-xs text-brand-300">{{ auth()->user()->primaryRole()?->name ?? __('No role assigned') }}</p>

            <div class="mt-3 flex gap-2">
                <a href="{{ route('profile') }}" wire:navigate class="flex-1 rounded-md bg-white/10 px-3 py-1.5 text-center text-xs font-bold uppercase tracking-wide text-white hover:bg-white/20">{{ __('Profile') }}</a>
                <button wire:click="logout" class="flex-1 rounded-md bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-wide text-white hover:bg-white/20">{{ __('Log out') }}</button>
            </div>
        </div>
    </aside>
</div>
