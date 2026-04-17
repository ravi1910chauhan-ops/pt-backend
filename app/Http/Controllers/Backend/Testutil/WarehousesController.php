<?php

namespace App\Http\Controllers\Backend\Testutil;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class WarehousesController extends Controller
{
    public function recalculate()
    {
        Artisan::call("warehouses:recalculate");
        return Artisan::output();
    }
}
?