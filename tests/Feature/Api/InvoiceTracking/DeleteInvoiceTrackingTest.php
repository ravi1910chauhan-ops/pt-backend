<?php

namespace Tests\Feature\Api\InvoiceTracking;

use App\Models\Auth\User;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use Tests\ProviderDataTrait;
use Tests\PermissionTestTrait;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\WarehouseTableSeeder;
use Database\Seeders\TrackingNumberTableSeeder;

class DeleteInvoiceTrackingTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public $itemId;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_DELETE;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/invoice-tracking-number/' . $this->itemId;
    }

    /** @test */
    public function testDeleteSuccess()
    {
        $this->seed(UsersTableSeeder::class);
        $admin = User::query()->where('id', UsersTableSeeder::DEFAULT_ADMIN)->firstOrFail();
        $this->loginUser($admin);

        $this->seed(WarehouseTableSeeder::class);
        $this->seed(ItemTableSeeder::class);
        $this->seed(TrackingNumberTableSeeder::class);

        $tracking = InvoiceTrackingNumber::factory()->create();
        $this->itemId = $tracking->id;

        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(204);
        }
    }
}
