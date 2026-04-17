<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class SwaggerController extends Controller
{
    public function json()
    {
        $path = request()->path;
        $method = request()->method;
        $schema = request()->schema;
        if ($path && $method && !$schema) {
            return file_get_contents(resource_path('swagger/path/'.$path.'/'.$method.'.json'));
        }
        if ($schema) {
            return file_get_contents(resource_path('swagger/schema/'.$schema.'.json'));
        }
        return file_get_contents(resource_path('swagger/swagger.json'));
    }
}
