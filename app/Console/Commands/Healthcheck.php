<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Healthcheck\Healthcheck as HealthcheckService;

class Healthcheck extends Command
{
    protected $name = 'health:check';

    protected $description = 'Check process status';

    protected $signature = 'health:check';

    /**
     * @return int
     */
    public function handle(HealthcheckService $service): int
    {
        $service->checkProcess();

        return self::SUCCESS;
    }
}
