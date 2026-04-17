<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Ticket\TicketChangeStatus;
use App\Http\Requests\Api\User\UpdateUser;
use App\Models\Auth\User;
use Tests\TestCase;

class TicketStatusChange extends TestCase
{
    public function testRules()
    {
        $service = new TicketChangeStatus();
        $result = $service->rules();

        $this->assertIsArray($result);
    }
}
