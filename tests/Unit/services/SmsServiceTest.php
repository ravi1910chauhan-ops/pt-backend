<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Sms;

use Tests\TestCase;
use Twilio\Rest\Client;
use Twilio\Exceptions\RestException;

class SmsServiceTest extends TestCase
{

    public function testAll()
    {
        $client = new Client(getenv("TWILIO_SID"), getenv("TWILIO_AUTH_TOKEN"));
        $this->expectException(RestException::class);
        $client->messages->create('+123456789', ['from' => '+123456789', 'body' => 'test']);
    }
}
