<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ClearTokens extends Command
{
    protected $name = 'clear:tokens';

    protected $description = 'Delete expired user tokens';

    protected $signature = 'clear:tokens';

    /**
     * @return int
     */
    public function handle(): int
    {
        DB::table('oauth_access_tokens')
            ->where('expires_at', '<', date('Y-m-d H:i:s', time()))
            ->delete();

        return self::SUCCESS;
    }
}
