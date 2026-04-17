<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Sms;

use Twilio\Rest\Client;

class SmsService
{

    public $accountSid;
    private $authToken;
    private $twilioNumber;

    public $client;

    public function __construct()
    {
        $this->accountSid = Config('services.twilio.accountSid');
        $this->authToken = Config('services.twilio.authToken');
        $this->twilioNumber = Config('services.twilio.twilioNumber');
        $this->client = new Client($this->accountSid, $this->authToken);
    }

    /**
     * Sends sms to user using Twilio's programmable sms client
     * @param string $message
     * @param string|null $phoneNumber
     * @return void
     */
    public function sendMessage(string $message, ?string $phoneNumber): void
    {
        if ($phoneNumber != null) {
            $client = new Client($this->accountSid, $this->authToken);
            $client->messages->create($phoneNumber, ['from' => $this->twilioNumber, 'body' => $message]);
        }
    }
}
