<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Support\Facades\DB;

class AlterTableTicketType extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('ticket_types', function($table) {
            $table->unsignedBigInteger('deleted_at')->nullable();
            $table->tinyInteger('is_default')->after('title')->default(0);
            $table->tinyInteger('is_used')->after('is_default')->default(0);
        });
        $routes = [
            [
                'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_DELETE,
                'role_id' => User::ROLE_BUYER,
            ],
        ];
        foreach ($routes as $route) {
            DB::table('role_routes')->where('route_id', $route['route_id'])
                ->where('role_id', $route['role_id'])->delete();
        }
        for ($i = 1; $i < 14; $i++) {
            DB::table('ticket_types')->where('id', $i)->update(['is_default' => true]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ticket_types', function($table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('ticket_types', function($table) {
            $table->dropColumn('is_default');
        });
        Schema::table('ticket_types', function($table) {
            $table->dropColumn('is_used');
        });
    }
}