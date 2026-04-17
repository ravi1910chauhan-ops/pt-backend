<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace App\Services\Sellercloud;

use App\Models\Synchronize\SynchronizeLog;
use App\Models\Synchronize\SynchronizeTask;

/**
 * Class SyncService
 */
abstract class SyncService
{
    /**
     * @var SellecloudClient
     */
    public $client;

    /**
     * @var SynchronizeTask
     */
    public $task;

    /**
     * @var SynchronizeLog
     */
    public $entityLog;

    /**
     */
    protected $config;

    public function __construct()
    {
        $this->client = new SellecloudClient(config('sellercloud'));
        $this->config = config('sellercloud');
    }

    /*
     * Method should contain synchronisation logic for each particular child class
     */
    abstract public function sync();
}
