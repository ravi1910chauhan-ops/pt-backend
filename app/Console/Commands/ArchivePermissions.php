<?php

namespace App\Console\Commands;

use DB;
use Illuminate\Console\Command;

class ArchivePermissions extends Command
{
    protected $name = 'archive:permissions';

    protected $description = 'Remove all permissions for create, update, delete, deleteOwn operations';

    protected $signature = 'archive:permissions';

    /**
     */
    public function handle(): void
    {
        $routeIds = DB::table('routes')
            ->whereIn('action', ['create', 'update', 'updateOwn', 'delete', 'deleteOwn'])
            ->pluck('id');

        DB::table('role_routes')
            ->whereIn('route_id', $routeIds)
            ->delete();

        // delete backup routes
        $routeIds = DB::table('routes')
            ->whereIn('group', ['backup'])
            ->pluck('id');

        DB::table('role_routes')
            ->whereIn('route_id', $routeIds)
            ->delete();
    }
}
