<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;
use Illuminate\Container\Container;
use ReflectionClass;

class HandlerTest extends TestCase
{

    public function testAll()
    {
        $container = Container::getInstance();
        $error = new Handler($container);
        $exception = new NotFoundHttpException('test error');

        $class = new ReflectionClass(Handler::class);
        $method = $class->getMethod('shouldntReport');
        $method->setAccessible(true);
        $result = $method->invokeArgs($error, [$exception]);
        
        $this->assertTrue($result);
        $this->assertNull($error->report($exception));
    }
}
