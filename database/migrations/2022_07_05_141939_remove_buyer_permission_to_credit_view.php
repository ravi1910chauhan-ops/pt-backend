<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Role\Route;
use Illuminate\Database\Migrations\Migration;

class RemoveBuyerPermissionToCreditView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Route::query()
            ->where('id', ConstantRoleHelper::ROUTE_CREDIT_CHARGE_TOTAL)
            ->update(['action' => 'list']);
    }
}
