<?php

use App\Models\Role;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public ?int $editingRoleId = null;

    /** @var list<string> */
    public array $selected = [];

    public function managePermissions(int $roleId): void
    {
        $this->authorize('roles.manage-permissions');

        $role = Role::findOrFail($roleId);

        $this->editingRoleId = $role->id;
        $this->selected = $role->permissions->pluck('name')->all();

        $this->dispatch('open-modal', 'manage-permissions');
    }

    public function toggleModule(string $module): void
    {
        $features = array_keys(config("modules.{$module}.features", []));

        $this->selected = array_diff($features, $this->selected) === []
            ? array_values(array_diff($this->selected, $features))
            : array_values(array_unique([...$this->selected, ...$features]));
    }

    public function savePermissions(): void
    {
        $this->authorize('roles.manage-permissions');

        $role = Role::findOrFail($this->editingRoleId);

        $role->syncPermissions($this->catalogue()->keys()->intersect($this->selected)->values()->all());

        $this->dispatch('close-modal', 'manage-permissions');
        $this->dispatch('permissions-saved');
    }

    /**
     * @return Collection<string, array{label: string, route?: string}>
     */
    private function catalogue(): Collection
    {
        return collect(config('modules'))->pluck('features')->collapse();
    }

    /**
     * @return array{roles: Collection<int, Role>, modules: array<string, mixed>, editingRole: ?Role}
     */
    public function with(): array
    {
        $this->authorize('roles.view');

        return [
            'roles' => Role::query()->withCount(['permissions', 'users'])->orderBy('id')->get(),
            'modules' => config('modules'),
            'editingRole' => $this->editingRoleId ? Role::find($this->editingRoleId) : null,
        ];
    }
}; ?>

<x-slot name="header">
    <h2 class="text-2xl font-extrabold leading-tight text-gray-900">{{ __('Roles') }}</h2>
    <p class="text-xs text-gray-600">{{ __('What each role can see (scope) and do (permissions).') }}</p>
</x-slot>

<div class="flex flex-col gap-4 p-4 sm:p-6">
    <x-action-message on="permissions-saved" class="text-sm font-bold text-green-700">{{ __('Permissions saved.') }}</x-action-message>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-left text-xs">
            <thead class="bg-gray-50 text-[10px] font-extrabold uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-2">{{ __('ID') }}</th>
                    <th class="px-4 py-2">{{ __('Role') }}</th>
                    <th class="px-4 py-2">{{ __('Description') }}</th>
                    <th class="px-4 py-2">{{ __('Scope') }}</th>
                    <th class="px-4 py-2">{{ __('Dashboard') }}</th>
                    <th class="px-4 py-2">{{ __('Permissions') }}</th>
                    <th class="px-4 py-2">{{ __('Users') }}</th>
                    <th class="px-4 py-2">{{ __('Status') }}</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($roles as $role)
                    <tr wire:key="role-{{ $role->id }}">
                        <td class="px-4 py-2 text-gray-500">{{ $role->id }}</td>
                        <td class="px-4 py-2 font-bold text-gray-900">{{ $role->name }}</td>
                        <td class="px-4 py-2">{{ $role->description }}</td>
                        <td class="px-4 py-2">{{ $role->role_group->label() }}</td>
                        <td class="px-4 py-2">{{ config("dashboards.{$role->dashboard->value}.title") }}</td>
                        <td class="px-4 py-2">{{ $role->permissions_count }}</td>
                        <td class="px-4 py-2">{{ $role->users_count }}</td>
                        <td class="px-4 py-2">
                            <span @class(['rounded-full px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide', 'bg-green-100 text-green-800' => $role->is_active, 'bg-gray-100 text-gray-600' => ! $role->is_active])>
                                {{ $role->is_active ? __('Active') : __('Inactive') }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-right">
                            @can('roles.manage-permissions')
                                <button type="button" wire:click="managePermissions({{ $role->id }})" class="text-xs font-bold uppercase tracking-wide text-brand-700 hover:text-brand-900">
                                    {{ __('Manage permissions') }}
                                </button>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <x-modal name="manage-permissions" maxWidth="2xl" focusable>
        <form wire:submit="savePermissions" class="flex max-h-[85vh] flex-col">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-lg font-bold text-gray-900">{{ __('Assign rights') }}</h3>
                <p class="text-xs text-gray-600">{{ $editingRole?->name }}</p>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-4">
                <ul class="flex flex-col divide-y divide-gray-100">
                    @foreach ($modules as $key => $module)
                        <li wire:key="module-{{ $key }}" x-data="{ open: false, features: @js(array_keys($module['features'])) }" class="py-2">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500"
                                       :checked="features.every(f => $wire.selected.includes(f))"
                                       @change="$wire.toggleModule('{{ $key }}')">
                                <button type="button" @click="open = ! open" class="flex flex-1 items-center justify-between text-left text-sm font-bold text-gray-900">
                                    {{ $module['label'] }}
                                    <span class="text-xs font-normal text-gray-500" x-text="features.filter(f => $wire.selected.includes(f)).length + ' / ' + features.length"></span>
                                </button>
                            </div>

                            <div x-show="open" x-transition class="mt-2 grid gap-2 pl-7 sm:grid-cols-2" style="display: none;">
                                @foreach ($module['features'] as $permission => $feature)
                                    <label class="flex items-center gap-2 text-xs text-gray-700">
                                        <input type="checkbox" wire:model="selected" value="{{ $permission }}" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                        {{ $feature['label'] }}
                                    </label>
                                @endforeach
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-100 px-6 py-4">
                <x-secondary-button x-on:click="$dispatch('close')">{{ __('Cancel') }}</x-secondary-button>
                <x-primary-button>{{ __('Save') }}</x-primary-button>
            </div>
        </form>
    </x-modal>
</div>
