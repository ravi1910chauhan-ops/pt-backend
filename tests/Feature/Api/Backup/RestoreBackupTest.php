<?php

namespace Tests\Feature\Api\Backup;

use App\Models\Auth\User;
use Database\Seeders\BackupTaskTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use App\Models\Backup\BackupTask;
use Illuminate\Support\Facades\DB;

class RestoreBackupTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/backup/restore';
    }

    private function sendRequest(array $data)
    {
        return $this->send($this->getMethod(), $this->getUrl(), $data['request']);
    }

    /** @test */
    public function testRestoreSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $version = (int)DB::table('migrations')
            ->orderBy('id', 'desc')->pluck('id')->first();
        $model = BackupTask::factory()->create(['db_migrations' => $version]);
        $this->loginUser(User::where('id', UsersTableSeeder::ADMIN2)->first());
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(201);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($user);
        foreach ($this->getProviderData('validation') as $data) {
            $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422);
            $response->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testRestoreValidation()
    {
        $this->seed(UsersTableSeeder::class);
        $oldModel = BackupTask::factory()->create(['db_migrations' => 100]);
        $newModel = BackupTask::factory()->create(['db_migrations' => 500]);
        $this->loginUser(User::where('id', UsersTableSeeder::ADMIN2)->first());
        foreach ($this->getProviderData('validationRestore') as $data) {
            $response = $this->sendRequest($data);
            $response->assertStatus(422);
            $response->assertSeeText('The database you want to restore is not compatible with the current version of the system');
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $this->seed(BackupTaskTableSeeder::class);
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
