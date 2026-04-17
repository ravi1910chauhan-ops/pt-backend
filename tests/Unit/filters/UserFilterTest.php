<?php
namespace Tests\Unit\filters;

use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;
use App\ModelFilters\UserFilter;
use App\Models\Auth\User;

class UserFilterTest extends TestCase
{
    public function testAll()
    {
        $query = User::all();
        $result = (new UserFilter($query))->userId(UsersTableSeeder::DEFAULT_ADMIN);

        $this->assertNull($result);

        $result = (new UserFilter($query))->search('test');

        $this->assertNull($result);

        $result = (new UserFilter($query))->role(User::ROLE_ADMIN);

        $this->assertNull($result);
    }
}
