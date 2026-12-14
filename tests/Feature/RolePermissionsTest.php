<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class RolePermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function staff(string $role): User
    {
        $user = User::factory()->inBranch(Branch::factory()->create())->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_admin_can_replace_a_roles_permissions(): void
    {
        $agent = Role::findByName('Agent');

        $this->actingAs($this->staff('Information Technology'));

        $component = Volt::test('pages.roles.index')
            ->call('managePermissions', $agent->id);

        $this->assertEqualsCanonicalizing(['dashboard.view', 'customers.register'], $component->get('selected'));

        $component
            ->set('selected', ['dashboard.view', 'loans.calculator'])
            ->call('savePermissions')
            ->assertHasNoErrors();

        $this->assertEqualsCanonicalizing(
            ['dashboard.view', 'loans.calculator'],
            $agent->fresh()->permissions->pluck('name')->all(),
        );
    }

    public function test_unknown_permissions_are_ignored_on_save(): void
    {
        $agent = Role::findByName('Agent');

        $this->actingAs($this->staff('Information Technology'));

        Volt::test('pages.roles.index')
            ->call('managePermissions', $agent->id)
            ->set('selected', ['dashboard.view', 'not.a-permission'])
            ->call('savePermissions');

        $this->assertSame(['dashboard.view'], $agent->fresh()->permissions->pluck('name')->all());
    }

    public function test_module_toggle_selects_then_clears_every_feature(): void
    {
        $this->actingAs($this->staff('Information Technology'));

        $component = Volt::test('pages.roles.index')
            ->set('selected', ['dashboard.view'])
            ->call('toggleModule', 'accounts');

        $this->assertEqualsCanonicalizing(
            ['dashboard.view', 'accounts.suspended', 'accounts.recon', 'accounts.transfers', 'accounts.mpesa-search'],
            $component->get('selected'),
        );

        $component->call('toggleModule', 'accounts')->assertSet('selected', ['dashboard.view']);
    }

    public function test_viewing_roles_without_manage_right_cannot_change_permissions(): void
    {
        $viewer = $this->staff('Field Officer');
        $viewer->givePermissionTo('roles.view');
        $agent = Role::findByName('Agent');

        $this->actingAs($viewer);

        Volt::test('pages.roles.index')
            ->assertDontSee('Manage permissions')
            ->call('managePermissions', $agent->id)
            ->assertForbidden();

        Volt::test('pages.roles.index')
            ->set('editingRoleId', $agent->id)
            ->set('selected', ['roles.manage-permissions'])
            ->call('savePermissions')
            ->assertForbidden();

        $this->assertFalse($agent->fresh()->hasPermissionTo('roles.manage-permissions'));
    }

    public function test_roles_page_is_forbidden_without_view_right(): void
    {
        $this->actingAs($this->staff('Field Officer'))
            ->get(route('roles.index'))
            ->assertForbidden();
    }
}
