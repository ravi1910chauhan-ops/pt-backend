<?php

namespace Tests\Unit\services\Sellercloud;

use App\Models\Image\Image;
use App\Models\Image\ImageRelation;
use App\Models\Item\Item;
use App\Models\Synchronize\SynchronizeLog;
use App\Services\Sellercloud\ItemSyncService;
use App\Services\Sellercloud\SyncStatus;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class ItemSyncServiceTest extends TestCase
{
    private $item;

    private function arrangeData()
    {
        $this->item = Item::factory()->create([
            'title' => 'Item title',
            'description' => 'Some desc',
            'sku' => 'itemSku1',
            'price' => 11.11,
            'cost' => 12.12,
            'commission' => 0.03,
            'sync' => true,
            'sync_status' => SyncStatus::SYNC_REQUIRED,
            'sync_images_status' => SyncStatus::SUCCEED,
            'sync_id' => ''
        ]);
    }

    /**
     * Scenario: Given item is created on PM
     * We need to make sure that:
     * 1) item is created on SC
     */
    public function testCreate()
    {
        // Arrange data
        $this->arrangeData();

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2035-09-09 00:00:00'], 200)
            // get product by id
            ->push(['Items' => []], 200)
            // create product
            ->push([], 200)
            // update product details
            ->push([], 200)
            // update product advanced settings
            ->push([], 200);


        (new ItemSyncService())->sync();

        // check that product data was sent correctly
        Http::assertSent(function (Request $request) {
            if ((Str::contains($request->url(), 'rest/api/Products') && $request->method() == "POST")) {
                $data = $request->data();

                return $data['ProductName'] == $this->item->title &&
                    $data['ProductSKU'] == 'itemSku1' &&
                    $data['ProductTypeName'] == 'Default' &&
                    $data['DefaultPrice'] == 11.11 &&
                    $data['SiteCost'] == ((double)12.12 + (double)0.03);
            }
            return false;
        });

        $this->item->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->item->id])->first();
        $this->assertEquals('itemSku1', $this->item->sync_id);
        $this->assertEquals(1, $this->item->sync_status);
        $this->assertEquals(1, $this->item->sync_images_status);

        $this->assertEquals(SyncStatus::SUCCEED, $this->item->sync_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }

    /**
     * Scenario: Given item is created on PM
     * We need to make sure that:
     * 1) item is created on SC
     * 2) Advanced settings are also updated on SC
     */
    public function testCreateWithAdvancedSettings()
    {
        // Arrange data
        $this->arrangeData();
        $this->item->sellercloud_serial_required = 1;
        $this->item->box_quantity = 3;
        $this->item->required_serial_length = 10;
        $this->item->update();

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2035-09-09 00:00:00'], 200)
            // get product by id
            ->push(['Items' => []], 200)
            // create product
            ->push([], 200)
            // update product details
            ->push([], 200)
            // update product advanced settings
            ->push([], 200);

        // ACT
        (new ItemSyncService())->sync();

        // ASSERT
        Http::assertSent(function (Request $request) {
            if ((Str::contains($request->url(), '/Catalog/AdvancedInfo') && $request->method() == "PUT")) {
                $data = $request->data();
                return $data['Fields'][0]['Name'] == 'RequireSerialNumberScanWhileShipping' &&
                    $data['Fields'][0]['Value'] == 1 &&
                    $data['Fields'][1]['Name'] == 'QtyPerPallet' &&
                    $data['Fields'][1]['Value'] == 3 &&
                    $data['Fields'][2]['Name'] == 'SerialNumberLengthScanWhileShipping' &&
                    $data['Fields'][2]['Value'] == 10 &&
                    $data['Fields'][3]['Name'] == 'SerialNumberLengthScanWhileShippingUseDefault' &&
                    $data['Fields'][3]['Value'] == false;
            }
            return false;
        });
    }

    /**
     * Scenario: Given item with image is created on PM
     * We need to make sure that:
     * 1) item is created on SC
     * 2) Advanced settings are also updated on SC
     * 3) Image is added to SC
     */
    public function testCreateWithImage()
    {
        // Arrange data
        $this->arrangeData();
        $this->item->sync_images_status = SyncStatus::SYNC_REQUIRED;
        $this->item->update();
        $uploadedFile = UploadedFile::fake()->image('photo1.jpg');
        $image = Image::factory()->create(['url' => $uploadedFile->getPathname()]);
        ImageRelation::factory()->create([
            'model' => ImageRelation::MODEL_ITEM,
            'model_id' => $this->item->id,
            'image_id' => $image->id
        ]);

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2035-09-09 00:00:00'], 200)
            // get product by id
            ->push(['Items' => []], 200)
            // create product
            ->push([], 200)
            // update product details
            ->push([], 200)
            // update product advanced settings
            ->push([], 200)
            // get product images
            ->push([], 200)
            // create product image
            ->push([], 200);

        // ACT
        (new ItemSyncService())->sync();

        // ASSERT
        Http::assertSent(function (Request $request) {
            if ((Str::contains($request->url(), '/ProductImage') && $request->method() == "POST")) {
                $data = $request->data();
                return $data['ProductID'] == 'itemSku1' &&
                    $data['Properties']['IsDefault'] == true;
            }
            return false;
        });

        $this->item->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->item->id])->first();
        $this->assertEquals('itemSku1', $this->item->sync_id);
        $this->assertEquals(SyncStatus::SUCCEED, $this->item->sync_status);
        $this->assertEquals(SyncStatus::SUCCEED, $this->item->sync_images_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }


    /**
     * Scenario: Given item is updated on PM
     * We need to make sure that:
     * 1) item is updated on SC
     * 2) Advanced settings are also updated on SC
     */
    public function testUpdate()
    {
        // Arrange data
        $this->arrangeData();
        $this->item->sync_id = 'itemSku1';
        $this->item->update();

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2035-09-09 00:00:00'], 200)
            // get product by id
            ->push(['Items' => ['ProductId' => 'itemSku1']], 200)
            // update product details
            ->push([], 200)
            // update product advanced settings
            ->push([], 200);


        (new ItemSyncService())->sync();

        // check that product data was updated correctly
        Http::assertSent(function (Request $request) {
            if ((Str::contains($request->url(), '/Catalog/BasicInfo') && $request->method() == "PUT")) {
                $data = $request->data();
                return
                    $data['ProductName'] == 'Item title' &&
                    $data['ProductTypeName'] == 'Default' &&
                    $data['UPC'] == '' &&
                    $data['LongDescription'] == 'Some desc' &&
                    $data['MasterSKU'] == 'itemSku1' &&
                    $data['ASIN'] == '' &&
                    $data['DefaultPrice'] == 11.11 &&
                    $data['SiteCost'] == ((double)12.12 + (double)0.03) &&
                    $data['SitePrice'] == 11.11;
            }
            return false;
        });

        $this->item->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->item->id])->first();
        $this->assertEquals('itemSku1', $this->item->sync_id);
        $this->assertEquals(1, $this->item->sync_status);

        $this->assertEquals(SyncStatus::SUCCEED, $this->item->sync_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }

    /**
     * Scenario: Given item is updated on PM and new image was attached
     * We need to make sure that:
     * 1) item is updated on SC
     * 2) Advanced settings are also updated on SC
     * 3) Old image is deleted from SC
     * 4) New image is added to SC
     */
    public function testUpdateImageUpdating()
    {
        // Arrange data
        $this->arrangeData();
        $this->item->sync_id = 'itemSku1';
        $this->item->sync_images_status = SyncStatus::SYNC_REQUIRED;
        $this->item->update();
        $uploadedFile = UploadedFile::fake()->image('photo1.jpg');
        $image = Image::factory()->create(['url' => $uploadedFile->getPathname()]);
        ImageRelation::factory()->create([
            'model' => ImageRelation::MODEL_ITEM,
            'model_id' => $this->item->id,
            'image_id' => $image->id
        ]);

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2035-09-09 00:00:00'], 200)
            // get product by id
            ->push(['Items' => ['ProductId' => 'itemSku1']], 200)
            // update product details
            ->push([], 200)
            // update product advanced settings
            ->push([], 200)
            // get product images
            ->push([['ImageID' => '333']], 200) // imitate there is an image to delete
            // delete image
            ->push([], 200)
            // create new image
            ->push([], 200);

        // ACT
        (new ItemSyncService())->sync();

        // ASSERT
        // Check that delete image request was sent with the id of the image
        Http::assertSent(function (Request $request) {
            return (Str::contains($request->url(), '/ProductImage/333') && $request->method() == "DELETE");
        });
        // Check that image creation request was sent
        Http::assertSent(function (Request $request) {
            if ((Str::contains($request->url(), '/ProductImage') && $request->method() == "POST")) {
                $data = $request->data();
                return $data['ProductID'] == 'itemSku1' &&
                    $data['Properties']['IsDefault'] == true;
            }
            return false;
        });

        $this->item->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->item->id])->first();
        $this->assertEquals(SyncStatus::SUCCEED, $this->item->sync_status);
        $this->assertEquals(SyncStatus::SUCCEED, $this->item->sync_images_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }

    /**
     * Scenario: Given item is updated on PM and image was deleted
     * We need to make sure that:
     * 1) item is updated on SC
     * 2) Advanced settings are also updated on SC
     * 3) Image is deleted from SC
     */
    public function testUpdateImageDeletion()
    {
        // Arrange data
        $this->arrangeData();
        $this->item->sync_id = 'itemSku1';
        $this->item->sync_images_status = SyncStatus::SYNC_REQUIRED;
        $this->item->update();

        // Act
        Http::fakeSequence()
            // get access token
            ->push(['access_token' => 'someFakeToken', '.expires' => '2035-09-09 00:00:00'], 200)
            // get product by id
            ->push(['Items' => ['ID' => 'itemSku1']], 200)
            // update product details
            ->push([], 200)
            // update product advanced settings
            ->push([], 200)
            // get product images
            ->push([['ImageID' => '333']], 200) // imitate there is an image to delete
            // delete image
            ->push([], 200);

        // ACT
        (new ItemSyncService())->sync();

        // ASSERT
        // Check that delete image request was sent with the id of the image
        Http::assertSent(function (Request $request) {
            return (Str::contains($request->url(), '/ProductImage/333') && $request->method() == "DELETE");
        });
        // Check that no new  image creation request was sent
        Http::assertNotSent(function (Request $request) {
            return (Str::contains($request->url(), '/ProductImage') && $request->method() == "POST");
        });

        $this->item->refresh();
        $logItem = SynchronizeLog::where(['entity_id' => $this->item->id])->first();
        $this->assertEquals(SyncStatus::SUCCEED, $this->item->sync_status);
        $this->assertEquals(SyncStatus::SUCCEED, $this->item->sync_images_status);
        $this->assertEquals(SynchronizeLog::STATUS_SUCCESS, $logItem->status);
    }
}
