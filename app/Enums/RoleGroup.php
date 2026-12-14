<?php

namespace App\Enums;

/**
 * The widest organisational scope a role may see data for.
 */
enum RoleGroup: string
{
    case Company = 'company';
    case Region = 'region';
    case Branch = 'branch';
    case Individual = 'individual';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
