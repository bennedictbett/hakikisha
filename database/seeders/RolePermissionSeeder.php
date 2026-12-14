<?php

namespace Database\Seeders;

use App\Enums\DashboardVariant;
use App\Enums\RoleGroup;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Sync permissions from config/modules.php and (re)apply the default role matrix.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $catalogue = collect(config('modules'))->map(fn (array $module) => array_keys($module['features']));

        $catalogue->flatten()->each(fn (string $name) => Permission::findOrCreate($name, 'web'));

        // Model events may be muted by the caller, so the registrar cache won't self-clear.
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->roles() as [$name, $description, $group, $dashboard, $isActive, $grants]) {
            $role = Role::updateOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['description' => $description, 'role_group' => $group, 'dashboard' => $dashboard, 'is_active' => $isActive],
            );

            $role->syncPermissions($this->expand($grants, $catalogue));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Grants may be "*" (everything), a module key (all its features) or a single permission.
     *
     * @param  list<string>  $grants
     * @param  Collection<string, list<string>>  $catalogue
     * @return list<string>
     */
    private function expand(array $grants, Collection $catalogue): array
    {
        return collect($grants)
            ->flatMap(fn (string $grant) => match (true) {
                $grant === '*' => $catalogue->flatten()->all(),
                $catalogue->has($grant) => $catalogue->get($grant),
                default => [$grant],
            })
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Roles in the reference system's order. Permission sets are our proposed defaults
     * and remain editable from Role Management.
     *
     * @return list<array{string, string, RoleGroup, DashboardVariant, bool, list<string>}>
     */
    private function roles(): array
    {
        return [
            ['Collections Officer', 'Branch User', RoleGroup::Individual, DashboardVariant::CollectionsOfficer, true, [
                'dashboard.view', 'customers.view', 'customers.statement', 'loans.schedule', 'loans.statement',
            ]],
            ['Agent', 'Agent user', RoleGroup::Region, DashboardVariant::Agent, true, [
                'dashboard.view', 'customers.register',
            ]],
            ['Relationship Officer', 'Branch User', RoleGroup::Individual, DashboardVariant::Officer, false, [
                'dashboard.view', 'customers.view', 'customers.register', 'customers.statement',
                'loans.calculator', 'loans.book', 'loans.schedule',
            ]],
            ['Human Resource', 'Company user', RoleGroup::Company, DashboardVariant::HumanResource, true, [
                'dashboard.view', 'hr', 'pm', 'users.view', 'reports.browse',
            ]],
            ['Information Technology', 'Company user', RoleGroup::Company, DashboardVariant::Technology, true, [
                'dashboard', 'customers', 'accounts', 'reports', 'company', 'setup', 'users', 'roles',
            ]],
            ['Company User', 'Company User', RoleGroup::Company, DashboardVariant::Executive, true, ['*']],
            ['Region User', 'Region User', RoleGroup::Region, DashboardVariant::Regional, true, [
                'dashboard', 'customers.view', 'customers.statement',
                'loans.view', 'loans.schedule', 'loans.statement', 'reports.browse',
            ]],
            ['Branch User', 'Branch User', RoleGroup::Branch, DashboardVariant::Branch, true, [
                'dashboard.view', 'dashboard.collections', 'customers', 'group-loans.view',
                'loans.view', 'loans.schedule', 'loans.statement', 'loans.declined', 'loans.approve-branch',
                'accounts.suspended', 'accounts.mpesa-search', 'reports.browse', 'users.view',
            ]],
            ['Regional Manager', 'Regional User', RoleGroup::Region, DashboardVariant::Regional, true, [
                'dashboard', 'customers.view', 'customers.approve', 'customers.statement',
                'loans.view', 'loans.schedule', 'loans.statement', 'loans.declined', 'loans.approve-region', 'loans.reschedule',
                'loan-limits', 'reports.browse', 'users.view',
            ]],
            ['Head of Collection', 'Regional User', RoleGroup::Region, DashboardVariant::RegionalCollections, true, [
                'dashboard.view', 'dashboard.collections', 'customers.view', 'customers.statement',
                'loans.view', 'loans.schedule', 'loans.statement', 'loans.excess-recon',
                'penalties', 'accounts', 'company.sms', 'reports.browse',
            ]],
            ['Field Officer', 'Field Officer', RoleGroup::Individual, DashboardVariant::Officer, true, [
                'dashboard.view', 'customers.view', 'customers.register', 'customers.statement',
                'loans.calculator', 'loans.book', 'loans.schedule', 'loans.approve-officer',
            ]],
        ];
    }
}
