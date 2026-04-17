<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Requests\Api\User\UserProfileList;

class UserProfileListFormRequestTest extends TestCase
{

    public function testGetFieldName()
    {
        $value = (new UserProfileList())->getFieldName(UserProfileList::SORT_BY_CRETED_AT_ASC);

        $this->assertTrue($value === 'users.created_at');
    }

    public function testGetSortOrder()
    {
        $value = (new UserProfileList())->getSortOrder();

        $this->assertTrue($value === 'ASC');
    }
}
