<?php

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')] class extends Component {
    use WithPagination;

    #[Url]
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * @return array{users: LengthAwarePaginator<int, User>}
     */
    public function with(): array
    {
        $this->authorize('users.view');

        $users = User::query()
            ->visibleTo(auth()->user())
            ->with(['roles', 'branch'])
            ->when($this->search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('username', 'like', "%{$this->search}%")
                ->orWhere('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
                ->orWhere('phone', 'like', "%{$this->search}%")))
            ->orderBy('id')
            ->paginate(25);

        return ['users' => $users];
    }
}; ?>

<x-slot name="header">
    <h2 class="text-2xl font-extrabold leading-tight text-gray-900">{{ __('Users') }}</h2>
    <p class="text-xs text-gray-600">{{ __('Staff accounts within your scope.') }}</p>
</x-slot>

<div class="flex flex-col gap-4 p-4 sm:p-6">
    <div class="flex items-center gap-3">
        <x-text-input wire:model.live.debounce.300ms="search" type="search" placeholder="{{ __('Search username, name, email or phone') }}" class="w-full max-w-sm text-sm" />
        <span class="rounded-full bg-brand-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wide text-brand-700">{{ $users->total() }} {{ __('users') }}</span>
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-left text-xs">
            <thead class="bg-gray-50 text-[10px] font-extrabold uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-2">{{ __('ID') }}</th>
                    <th class="px-4 py-2">{{ __('Username') }}</th>
                    <th class="px-4 py-2">{{ __('Name') }}</th>
                    <th class="px-4 py-2">{{ __('Email') }}</th>
                    <th class="px-4 py-2">{{ __('Phone') }}</th>
                    <th class="px-4 py-2">{{ __('Role') }}</th>
                    <th class="px-4 py-2">{{ __('Branch') }}</th>
                    <th class="px-4 py-2">{{ __('Status') }}</th>
                    <th class="px-4 py-2">{{ __('Lock') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($users as $user)
                    <tr wire:key="user-{{ $user->id }}">
                        <td class="px-4 py-2 text-gray-500">{{ $user->id }}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{ $user->username }}</td>
                        <td class="px-4 py-2">{{ $user->name }}</td>
                        <td class="px-4 py-2">{{ $user->email }}</td>
                        <td class="px-4 py-2">{{ $user->phone }}</td>
                        <td class="px-4 py-2">{{ $user->primaryRole()?->name ?? '—' }}</td>
                        <td class="px-4 py-2">{{ $user->branch?->name ?? '—' }}</td>
                        <td class="px-4 py-2">
                            <span @class(['rounded-full px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide', 'bg-green-100 text-green-800' => $user->is_active, 'bg-gray-100 text-gray-600' => ! $user->is_active])>
                                {{ $user->is_active ? __('Active') : __('Inactive') }}
                            </span>
                        </td>
                        <td class="px-4 py-2">{{ $user->locked_at ? __('Locked') : __('Unlocked') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-gray-500">{{ __('No users found.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</div>
