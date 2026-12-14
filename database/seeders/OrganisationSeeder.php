<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo company structure plus one login per role (password: "password"). Local only.
 */
class OrganisationSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::firstOrCreate(['name' => 'Hakikisha Demo Ltd'], ['tagline' => 'Lending made certain']);

        $branches = [];

        foreach (['Nairobi' => ['Kawangware', 'Githurai'], 'Central' => ['Thika', 'Murang\'a']] as $regionName => $branchNames) {
            $region = Region::firstOrCreate(['company_id' => $company->id, 'name' => "{$regionName} Region"]);

            foreach ($branchNames as $branchName) {
                $branches[$branchName] = Branch::firstOrCreate(
                    ['region_id' => $region->id, 'name' => $branchName],
                    ['company_id' => $company->id],
                );
            }
        }

        $staff = [
            ['company.user', 'Company User', 'Kawangware'],
            ['it.admin', 'Information Technology', 'Kawangware'],
            ['hr.manager', 'Human Resource', 'Kawangware'],
            ['region.user', 'Region User', 'Kawangware'],
            ['regional.manager', 'Regional Manager', 'Kawangware'],
            ['head.collections', 'Head of Collection', 'Kawangware'],
            ['branch.user', 'Branch User', 'Kawangware'],
            ['field.officer', 'Field Officer', 'Kawangware'],
            ['relationship.officer', 'Relationship Officer', 'Kawangware'],
            ['collections.officer', 'Collections Officer', 'Kawangware'],
            ['agent', 'Agent', 'Kawangware'],
            ['githurai.officer', 'Field Officer', 'Githurai'],
            ['thika.officer', 'Field Officer', 'Thika'],
            ['thika.branch', 'Branch User', 'Thika'],
        ];

        foreach ($staff as [$username, $roleName, $branchName]) {
            $branch = $branches[$branchName];

            $user = User::updateOrCreate(['username' => $username], [
                'name' => str($username)->replace('.', ' ')->title()->toString(),
                'email' => "{$username}@hakikisha.test",
                'password' => 'password',
                'company_id' => $branch->company_id,
                'region_id' => $branch->region_id,
                'branch_id' => $branch->id,
                'is_active' => true,
            ]);

            $user->syncRoles([$roleName]);
        }
    }
}
