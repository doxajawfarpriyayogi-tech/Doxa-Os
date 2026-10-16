<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class RbacPermissionTest extends TestCase
{
    public function test_super_admin_has_all_permissions(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first();
        if ($superAdmin) {
            $this->assertTrue($superAdmin->hasPermission('custom.non_existent_permission'));
            $this->assertTrue($superAdmin->hasAnyPermission(['lead.view', 'project.edit']));
            $this->assertTrue($superAdmin->hasAllPermissions(['lead.view', 'invoice.view']));
        }
    }

    public function test_base_universal_permissions_are_granted_to_all_users(): void
    {
        $user = User::where('role', '!=', 'super_admin')->first();
        if ($user) {
            $this->assertTrue($user->hasPermission('dashboard.view'));
            $this->assertTrue($user->hasPermission('reminder.view'));
            $this->assertTrue($user->hasPermission('training.view'));
            $this->assertTrue($user->hasAnyPermission(['training.view', 'non.existent']));
        }
    }
}
