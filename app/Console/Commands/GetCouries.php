<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TrackingMore\TrackingMore;

class GetCouries extends Command
{
    protected $name = 'get:couriers';

    protected $description = 'Get couriers list';

    protected $signature = 'get:couriers';

    /**
     * @return int
     */
    public function handle(): int
    {
        $trackingMore = new TrackingMore(config('tracking'));
        $trackingMore->reloadCouriers = true;
        $trackingMore->loadCouriersData();

        return self::SUCCESS;
    }
}
