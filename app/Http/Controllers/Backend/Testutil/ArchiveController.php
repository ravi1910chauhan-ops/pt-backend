<?php

namespace App\Http\Controllers\Backend\Testutil;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class ArchiveController extends Controller
{
    public function clear()
    {
        ini_set('max_execution_time', 2000);
        Artisan::call("archive:clear-data");
        return Artisan::output();
    }

    public function csv($id)
    {
        ini_set('max_execution_time', 2000);
        Artisan::call("archive:csv {$id}");
        return Artisan::output();
    }
}
