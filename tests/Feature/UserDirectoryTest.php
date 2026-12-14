<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Region;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class UserDirectoryTest extends TestCase
{
    use RefreshDatabase;

    private Branch $homeBranch;

    private Branch $sameRegionBranch;

    private Branch $otherRegionBranch;

    private Branch $otherCompanyBranch;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $company = Company::factory()->create();
        $region = Region::factory()->for($company)->create();

        $this->homeBranch = Branch::factory()->for($region)->create(['company_id' => $company->id]);
        $this->sameRegionBranch = Branch::factory()->for($region)->create(['company_id' => $company->id]);
        $this->otherRegionBranch = Branch::factory()
            ->for(Region::factory()->for($company))
            ->create(['company_id' => $company->id]);
        $this->otherCompanyBranch = Branch::factory()->create();
    }

    private function staff(string $role, Branch $branch, string $username): User
    {
        $user = User::factory()->inBranch($branch)->create(['username' => $username]);
        $user->assignRole($role);

        return $user;
    }

    private function seedColleagues(): void
    {
        $this->staff('Field Officer', $this->homeBranch, 'home.officer');
        $this->staff('Field Officer', $this->sameRegionBranch, 'region.officer');
        $this->staff('Field Officer', $this->otherRegionBranch, 'company.officer');
        $this->staff('Field Officer', $this->otherCompanyBranch, 'outsider.officer');
    }

    public function test_branch_roles_only_see_their_branch(): void
    {
        $this->seedColleagues();
        $viewer = $this->staff('Branch User', $this->homeBranch, 'branch.viewer');

        $this->actingAs($viewer);

        Volt::test('pages.users.index')
            ->assertSee('home.officer')
            ->assertDontSee('region.officer')
            ->assertDontSee('company.officer')
            ->assertDontSee('outsider.officer');
    }

    public function test_region_roles_see_every_branch_in_their_region(): void
    {
        $this->seedColleagues();
        $viewer = $this->staff('Regional Manager', $this->homeBranch, 'region.viewer');

        $this->actingAs($viewer);

        Volt::test('pages.users.index')
            ->assertSee('home.officer')
            ->assertSee('region.officer')
            ->assertDontSee('company.officer')
            ->assertDontSee('outsider.officer');
    }

    public function test_company_roles_see_the_whole_company_only(): void
    {
        $this->seedColleagues();
        $viewer = $this->staff('Information Technology', $this->homeBranch, 'company.viewer');

        $this->actingAs($viewer);

        Volt::test('pages.users.index')
            ->assertSee('home.officer')
            ->assertSee('region.officer')
            ->assertSee('company.officer')
            ->assertDontSee('outsider.officer');
    }

    public function test_individual_roles_only_see_themselves(): void
    {
        $this->seedColleagues();
        $viewer = $this->staff('Field Officer', $this->homeBranch, 'solo.viewer');
        $viewer->givePermissionTo('users.view');

        $this->actingAs($viewer);

        Volt::test('pages.users.index')
            ->assertSee('solo.viewer')
            ->assertDontSee('home.officer');
    }

    public function test_search_narrows_the_list(): void
    {
        $this->seedColleagues();
        $viewer = $this->staff('Information Technology', $this->homeBranch, 'company.viewer');

        $this->actingAs($viewer);

        Volt::test('pages.users.index')
            ->set('search', 'region.off')
            ->assertSee('region.officer')
            ->assertDontSee('home.officer');
    }
}
