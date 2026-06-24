<?php

namespace App\Traits;

use App\Models\Role;
use App\Models\Permission;
use App\Models\UserGroup;

trait HasPermissions
{
    /**
     * User Roles
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role');
    }

    /**
     * User Groups
     */
    public function groups()
    {
        return $this->belongsToMany(UserGroup::class, 'user_group_pivot');
    }

    /**
     * Direct Overrides
     */
    public function directPermissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_user')
                    ->withPivot('is_allowed');
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission($permissionSlug)
    {
        // 1. Direct Override (Highest Priority)
        $override = $this->directPermissions()->where('slug', $permissionSlug)->first();
        if ($override) {
            return (bool) $override->pivot->is_allowed;
        }

        // 2. Roles
        foreach ($this->roles as $role) {
            if ($role->permissions()->where('slug', $permissionSlug)->first()) {
                return true;
            }
        }

        // 3. User Groups
        foreach ($this->groups as $group) {
            if ($group->permissions()->where('slug', $permissionSlug)->first()) {
                return true;
            }
        }

        return false;
    }
}
