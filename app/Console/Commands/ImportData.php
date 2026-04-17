<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Parser\DataParserService;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;

class ImportData extends Command
{
    protected $name = 'import:data';

    protected $description = 'Create user';

    protected $signature = 'import:data
                        {inputFile : File with data}
                        {configFile : Config file}';

    /**
     * @param DataParserService $service
     * @return int
     */
    public function handle(DataParserService $service): int
    {
        $inputFile = $this->argument('inputFile');
        $configFile = base_path() . '/app/Services/Parser/config/' .  $this->argument('configFile') . '.php';
        $service->showProcess = true;
        $result = $service->parse($inputFile, $configFile);
        
        $this->line('Total: ' . $result['total']);
        $this->line(' ');
        $this->line('Imported: ' . $result['imported']);
        $this->line(' ');
        $this->line('Ignored: ' . $result['ignored']);
        $this->line(' ');
        $this->line('Errors:');
        foreach ($result['errors'] as $error) {
            $this->line('Index: ' . Arr::get($error, 'index'));
            $this->line('Data: ' . Arr::get($error, 'data'));
            $this->line('Error: ' . Arr::get($error, 'error'));
            $this->line(' ');
        }

        return self::SUCCESS;
    }
}
