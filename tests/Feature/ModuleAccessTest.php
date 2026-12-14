<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleAccessTest extends TestCase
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

    public function test_sidebar_only_lists_modules_the_role_can_use(): void
    {
        $this->actingAs($this->staff('Field Officer'))
            ->get('/dashboard')
            ->assertSee('Loan Management')
            ->assertDontSee('Role Management');

        $this->actingAs($this->staff('Information Technology'))
            ->get('/dashboard')
            ->assertSee('Role Management')
            ->assertDontSee('Loan Management');
    }

    public function test_permitted_module_pages_are_reachable(): void
    {
        $this->actingAs($this->staff('Field Officer'))
            ->get(route('loans.create'))
            ->assertOk()
            ->assertSee('Book Loan');
    }

    public function test_module_pages_outside_the_role_are_forbidden(): void
    {
        $officer = $this->staff('Field Officer');

        $this->actingAs($officer)->get(route('accounts.suspended'))->assertForbidden();
        $this->actingAs($officer)->get(route('roles.index'))->assertForbidden();
        $this->actingAs($officer)->get(route('users.index'))->assertForbidden();
    }

    public function test_guests_cannot_reach_module_pages(): void
    {
        $this->get(route('loans.create'))->assertRedirect('/login');
    }
}
