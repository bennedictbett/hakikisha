<?php

namespace App\Http\Controllers;

use App\Enums\DashboardVariant;
use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the dashboard layout assigned to the viewer's role.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $variant = $user->primaryRole()?->dashboard ?? DashboardVariant::Officer;
        $layout = config("dashboards.{$variant->value}");

        $staff = User::query()->visibleTo($user);

        $metrics = [
            'staff_active' => (clone $staff)->where('is_active', true)->count(),
            'staff_inactive' => (clone $staff)->where('is_active', false)->count(),
            'staff_locked' => (clone $staff)->whereNotNull('locked_at')->count(),
            'roles' => Role::count(),
            'branches' => Branch::where('company_id', $user->company_id)->count(),
        ];

        $features = collect(config('modules'))->pluck('features')->collapse();

        $actions = collect($layout['actions'])
            ->filter(fn (string $permission) => isset($features[$permission]['route']) && $user->can($permission))
            ->map(fn (string $permission) => $features[$permission])
            ->values()
            ->all();

        return view('dashboard', [
            'layout' => $layout,
            'actions' => $actions,
            'metrics' => $metrics,
        ]);
    }
}
