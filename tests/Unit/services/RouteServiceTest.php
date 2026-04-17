<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Role\Route;
use App\Models\Role\Role;
use Tests\TestCase;
use App\Services\RouteService;
use ReflectionClass;
use Illuminate\Database\Eloquent\Collection;

class RouteServiceTest extends TestCase
{

    public function testTestAll()
    {
        $route = new Route;
        $route->group = 'user';
        $route->name = 'getUser';
        $route->action = 'view';
        
        $role = new Role;
        $role->group = 'user';
        $role->name = 'getUser';
        $role->action = 'view';
        
        $service = new RouteService;
        $collection = new Collection;
        $collection->add($role);
        $class = new ReflectionClass(RouteService::class);
        $method = $class->getMethod('prepareRoleRoutes');
        $method->setAccessible(true);
        $result = $method->invokeArgs($service, [$route, $collection]);
        $this->assertIsArray($result);
    }
}
