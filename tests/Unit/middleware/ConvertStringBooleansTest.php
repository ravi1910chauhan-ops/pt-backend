<?php

namespace App\Http\Middleware;

use Tests\TestCase;
use App\Http\Middleware\ConvertStringBooleans;
use ReflectionClass;

class ConvertStringBooleansTest extends TestCase {

    public function testTransform() {
        $class = new ReflectionClass(ConvertStringBooleans::class);
        $method = $class->getMethod('transform');
        $method->setAccessible(true);        
        $middleware = new ConvertStringBooleans();
        $result = $method->invokeArgs($middleware, ['test', 'True']);
        $this->assertTrue($result);
        
        $result = $method->invokeArgs($middleware, ['test', 'False']);
        $this->assertFalse($result);
        
        $result = $method->invokeArgs($middleware, ['test', 'test']);
        $this->assertIsString($result);
    }
}
