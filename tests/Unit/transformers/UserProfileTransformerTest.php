<?php

namespace Tests\Unit\transformers;

use App\Models\Auth\User;
use App\Models\Profile\UserProfile;
use App\Transformers\UserProfileTransformer;
use Tests\TestCase;

class UserProfileTransformerTest extends TestCase
{
    public function testTransform()
    {
        $user = User::factory()->create([]);
        $userProfile = UserProfile::factory()->create(['user_id' => $user->id]);
        $result = (new UserProfileTransformer())->transform($userProfile);

        $this->assertIsArray($result);
    }
}
