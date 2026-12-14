<?php

namespace App\Models\Concerns;

use App\Enums\RoleGroup;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Restricts queries to the slice of the organisation the viewer's role group may see.
 */
trait ScopedByOrganisation
{
    /**
     * Column holding the staff member a record belongs to, used for Individual-scope roles.
     */
    protected function ownerColumn(): string
    {
        return 'assigned_user_id';
    }

    public function scopeVisibleTo(Builder $query, User $viewer): void
    {
        match ($viewer->roleGroup()) {
            RoleGroup::Company => $query->where($this->qualifyColumn('company_id'), $viewer->company_id),
            RoleGroup::Region => $query->where($this->qualifyColumn('region_id'), $viewer->region_id),
            RoleGroup::Branch => $query->where($this->qualifyColumn('branch_id'), $viewer->branch_id),
            RoleGroup::Individual => $query->where($this->qualifyColumn($this->ownerColumn()), $viewer->id),
            null => $query->whereRaw('1 = 0'),
        };
    }
}
