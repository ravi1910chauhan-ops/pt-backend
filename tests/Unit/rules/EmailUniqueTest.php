<?php

namespace Tests\Unit\rules;

use App\Http\Rules\EmailUnique;
use App\Models\Auth\User;
use Tests\TestCase;

class EmailUniqueTest extends TestCase
{
    public function testRules()
    {
        $email = 'admin1@nosend.net';
        $user = User::factory()->create(['email' => $email]);
        $result = (new EmailUnique($user))->passes('', $email);

        $this->assertIsBool($result);
    }
}
