<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace Tests;

use App\Models\Auth\User;

trait PermissionTestTrait
{
    /**
     * @param array $userIds
     */
    protected function roles(array $userIds): void
    {
        foreach ($userIds as $userId) {
            $user = User::find($userId);
            $this->loginUser($user);
            $this->send($this->getMethod(), $this->getUrl())->assertForbidden();
        }
    }

    protected function assertRolesForbidden(array $roles, string $url): void
    {
        foreach ($roles as $role) {
            $user = User::factory()->create(['role_id' => $role]);
            $this->loginUser($user);
            $response = $this->send($this->getMethod(), $url);
            $roleName = $user->getRoleName();

            $this->assertEquals(
                403,
                $response->getStatusCode(),
                "Access is not forbidden for role {$roleName}"
            );
        }
    }

    protected function assertRolesAllowed(array $roles, string $url): void
    {
        foreach ($roles as $role) {
            $user = User::factory()->create(['role_id' => $role]);
            $this->loginUser($user);
            $response = $this->send($this->getMethod(), $url);
            $roleName = $user->getRoleName();
            $this->assertNotEquals(403, $response->getStatusCode(), "Not allowed access for role {$roleName}");
        }
    }
}
