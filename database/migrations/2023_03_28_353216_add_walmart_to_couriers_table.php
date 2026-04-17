<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\Image\ImageService;

class AddWalmartToCouriersTable extends Migration
{
    public function __construct()
    {
        $this->imageService = new ImageService();
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $key = 'images/tracking/walmart.png';
        $fullPath = public_path() . '/' . $key;
        $this->imageService->uploadImage($fullPath, $key, ['ACL' => 'public-read']);

        DB::table('couriers')->insert(
            [
                'name' => 'walmart',
                'url' => ImageService::getLink($key),
                'created_at' => time(),
                'updated_at' => time(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('couriers')->where('name', 'walmart')->delete();
    }
}
