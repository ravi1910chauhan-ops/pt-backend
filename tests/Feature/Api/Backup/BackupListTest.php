<?php

namespace Tests\Feature\Api\Backup;

use App\Models\Backup\BackupTask;
use App\Models\Profile\UserProfile;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\BackupTaskTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class BackupListTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public function getMethod():string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/backup';
    }

    public function testGetListSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(BackupTaskTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('list') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl())->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    public function testPagination()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(BackupTaskTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        BackupTask::factory()->count(25)->create();

        $response = $this->send($this->getMethod(), $this->getUrl(), []);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 26,
                'pageCount' => 2,
                'currentPage' => 1,
                'perPage' => 20
            ]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['page' => 2, 'perPage' => 10]);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 26,
                'pageCount' => 3,
                'currentPage' => 2,
                'perPage' => 10
            ]);
    }

    public function testSorting()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(BackupTaskTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        BackupTask::factory()->count(10)->create();

        //check default sorting
        $response = $this->send($this->getMethod(), $this->getUrl());
        $responseResult = $response->getContent();
        $responseResult = json_decode($responseResult, true);
        $this->checkArraySort('-createdAt', $responseResult['result']);

        //Check sorting by fields
        $fields = ['name', '-name', 'size', '-size', 'createdAt', '-createdAt', 'createdBy', '-createdBy'];
        foreach ($fields as $field) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['sort' => $field]);
            $response->assertStatus(200);
            $responseResult = $response->getContent();
            $responseResult = json_decode($responseResult, true);
            $this->checkArraySort($field, $responseResult['result']);
        }
    }

    public function testSearch()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(BackupTaskTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        /** @var User $user */
        $user1 = User::factory([
            'role_id' => User::ROLE_MANAGER,
            'uid' => 12345
        ])->create();
        $user2 = User::factory([
            'role_id' => User::ROLE_ADMIN,
            'uid' => 67890
        ])->create();
        $profile1 =  UserProfile::factory([
            'user_id' => $user1->id
        ])->create();
        $profile2 = UserProfile::factory([
            'user_id' => $user2->id
        ])->create();

        $backup1 = BackupTask::factory([
            'created_by' => $user1->uid
        ])->create();
        $backup2 = BackupTask::factory([
            'created_by' => $user2->uid
        ])->create();

        //partial search
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => '890']);
        $response->assertJsonFragment(['id' => $backup2->id]);
        $response->assertJsonMissing(['id' => $backup1->id]);

        //full match search
        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $backup2->created_by]);
        $response->assertJsonFragment(['id' => $backup2->id]);
        $response->assertJsonMissing(['id' => $backup1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $backup1->created_by]);
        $response->assertJsonFragment(['id' => $backup1->id]);
        $response->assertJsonMissing(['id' => $backup2->id]);
    }

    public function testStatus()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(BackupTaskTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        $backup1 = BackupTask::factory([
            'status' => BackupTask::STATUS_NEW
        ])->create();
        $backup2 = BackupTask::factory([
            'status' => BackupTask::STATUS_IN_PROCESS
        ])->create();

        //full match search
        $response = $this->send($this->getMethod(), $this->getUrl(), ['status' => $backup2->status]);
        $response->assertJsonFragment(['id' => $backup2->id]);
        $response->assertJsonMissing(['id' => $backup1->id]);

        $response = $this->send($this->getMethod(), $this->getUrl(), ['status' => $backup1->status]);
        $response->assertJsonFragment(['id' => $backup1->id]);
        $response->assertJsonMissing(['id' => $backup2->id]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_BUYER,
            UsersTableSeeder::USER_RECEIVER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
