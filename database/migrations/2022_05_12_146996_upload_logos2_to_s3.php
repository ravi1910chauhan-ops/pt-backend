<?php

use App\Services\Image\ImageService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\App;

class UploadLogos2ToS3 extends Migration
{
    public ImageService $imageService;

    public function __construct()
    {
        $this->imageService = new ImageService();
    }

    public const IMAGE_KEYS = [
        'images/logo/logo-dark.svg',
        'images/logo/logo-light.svg',
        'images/logo/logo-short.svg',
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
