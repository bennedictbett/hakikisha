<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function roleDashboards(): array
    {
        return [
            'company user' => ['Company User', 'Company Overview'],
            'information technology' => ['Information Technology', 'System Overview'],
            'human resource' => ['Human Resource', 'People Overview'],
            'regional manager' => ['Regional Manager', 'Region Overview'],
            'head of collection' => ['Head of Collection', 'Collections Overview'],
            'branch user' => ['Branch User', 'Branch Overview'],
            'field officer' => ['Field Officer', 'My Portfolio'],
            'collections officer' => ['Collections Officer', 'My Collections'],
            'agent' => ['Agent', 'Agent Desk'],
        ];
    }

    #[DataProvider('roleDashboards')]
    public function test_each_role_sees_its_own_dashboard(string $role, string $title): void
    {
        $user = User::factory()->inBranch(Branch::factory()->create())->create();
        $user->assignRole($role);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee($title);
    }

    public function test_quick_actions_only_include_permitted_features(): void
    {
        $user = User::factory()->inBranch(Branch::factory()->create())->create();
        $user->assignRole('Field Officer');
        $user->roles->first()->revokePermissionTo('loans.book');

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertSee(route('loans.calculator'))
            ->assertDontSee(route('loans.create'));
    }
}
