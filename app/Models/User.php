<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\RoleGroup;
use App\Models\Concerns\ScopedByOrganisation;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['username', 'name', 'email', 'phone', 'password', 'company_id', 'region_id', 'branch_id', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, ScopedByOrganisation;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'locked_at' => 'datetime',
        ];
    }

    protected function ownerColumn(): string
    {
        return 'id';
    }

    /**
     * Staff hold a single role, mirroring the reference system.
     */
    public function primaryRole(): ?Role
    {
        return $this->roles->first();
    }

    public function roleGroup(): ?RoleGroup
    {
        return $this->primaryRole()?->role_group;
    }

    /**
     * Human-readable name of the slice of the organisation this user can see.
     */
    public function scopeLabel(): string
    {
        return match ($this->roleGroup()) {
            RoleGroup::Company => $this->company?->name ?? 'Company',
            RoleGroup::Region => $this->region?->name ?? 'Region',
            RoleGroup::Branch => ($this->branch?->name ?? 'Branch').' Branch',
            RoleGroup::Individual => 'My portfolio',
            null => 'No access',
        };
    }

    /**
     * @return BelongsTo<Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * @return BelongsTo<Region, $this>
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * @return BelongsTo<Branch, $this>
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
