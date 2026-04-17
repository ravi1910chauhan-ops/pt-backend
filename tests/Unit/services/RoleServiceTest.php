<?php

declare(strict_types=1);

namespace App\Services\Permissions;

use App\Models\Auth\User;
use Tests\TestCase;
use App\Services\Permissions\RoleService;
use App\Helpers\ConstantRoleHelper;

class RoleServiceTest extends TestCase
{
    
    public function testTestAll()
    {       
        $service = new RoleService;
        $user = new User;
        $user->role_id = User::ROLE_BUYER;
        $this->assertTrue($service->isOwnPermission($user, ConstantRoleHelper::VIEW_TRACKING_NUMBER));
    }
}
