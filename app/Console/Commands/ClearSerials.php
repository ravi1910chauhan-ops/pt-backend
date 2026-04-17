<?php
namespace App\Console\Commands;

use App\Models\Serial\Serial;
use Illuminate\Console\Command;

class ClearSerials extends Command
{
    protected $name = 'clear:serials';

    protected $description = 'Delete unused serials that are not attached to receipt or invoice';

    protected $signature = 'clear:serials';

    /**
     * @return int
     */
    public function handle(): int
    {
        // TODO: https://w3tls.net/aq7NIG66541fbc081f470bd7445519ca8481de.png
        // It was a slow query we decided to move this clean to cron but maybe
        // it is easier to detach serials by each item and then this command will be removed

        Serial::query()
            ->whereDoesntHave('history')
            ->delete();

        return self::SUCCESS;
    }
}
