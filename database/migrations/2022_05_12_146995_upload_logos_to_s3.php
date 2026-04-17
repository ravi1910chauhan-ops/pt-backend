<?php

use App\Services\Image\ImageService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\App;

class UploadLogosToS3 extends Migration
{
    public ImageService $imageService;

    public function __construct()
    {
        $this->imageService = new ImageService();
    }

    public const IMAGE_KEYS = [
        'images/logo/logo.png',
        'images/logo/invoice.png',
        'images/logo/company.png',
    ];


    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!App::runningUnitTests()) {
            foreach (self::IMAGE_KEYS as $key) {
                $this->uploadFile($key);
            }
        }
    }

    private function uploadFile($key)
    {
        $fullPath = public_path() . '/' . $key;
        $this->imageService->uploadImage($fullPath, $key, ['ACL' => 'public-read']);
    }
}
