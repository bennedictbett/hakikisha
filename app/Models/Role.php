<?php

namespace App\Models;

use App\Enums\DashboardVariant;
use App\Enums\RoleGroup;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role_group' => RoleGroup::class,
            'dashboard' => DashboardVariant::class,
            'is_active' => 'boolean',
        ];
    }
}
