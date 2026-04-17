<?php
namespace Tests\Unit\services;

use Tests\TestCase;
use App\Services\Healthcheck\Healthcheck;

class HealthcheckServiceTest extends TestCase
{
    
    public function testAll()
    {
        $service = new Healthcheck();
        $service->setEmails(['test@nosend.net']);

        $result = $service->checkBackup();
        $this->assertTrue($result);
        
        $result = $service->checkSynchronization();
        $this->assertTrue($result);
        
        $result = $service->checkTrackingMoreAccount();
        $this->assertTrue($result);
        
        $result = $service->checkTwilioAccount();
        $this->assertTrue($result);
        
        $result = $service->checkProcess();
        $this->assertTrue($result);
    }
}
