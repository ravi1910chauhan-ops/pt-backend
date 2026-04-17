
 <?php

namespace App\Http\Controllers\Backend\Testutil;

use App\Http\Controllers\Controller;

class IndexController extends Controller
{
    public function index()
    {
        return view('testutil.index');
    }
}
