<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\File;

use App\Helpers\ConstantHelper;
use App\Models\File\File;
use App\Services\Image\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileService
{

    public $addYearToAlias = false;
    public $addMonthToAlias = false;

    private $disk;

    /**
     * @param string $disk
     */
    public function __construct(string $disk = 's3Private')
    {
        $this->disk = $disk;
    }

    /**
     * @param string $filePath
     * @param string $fileName
     * @param array $options
     * @return bool
     */
    public function uploadFile(string $filePath, string $fileName, array $options = []): bool
    {
        return Storage::disk($this->disk)->put($fileName, file_get_contents($filePath), $options);
    }

    /**
     * @param string $filePath
     * @param string $fileName
     * @return bool
     */
    public function readFile(string $filePath, string $fileName): bool
    {
        $content = Storage::disk($this->disk)->get($fileName);
        file_put_contents($filePath, $content);
        return is_writable($filePath);
    }

    /**
     * @param string $key
     * @return string
     */
    public static function getLink(string $key): string
    {
        $config = config('s3');
        $region = $config['region'];
        $bucket = Config('filesystems.disks.s3Private.bucket');
        $key = Config('filesystems.disks.s3Private.root') ?
            Config('filesystems.disks.s3Private.root') . '/' . $key : $key;

        return "https://{$bucket}.s3.$region.amazonaws.com/{$key}";
    }

    /**
     * @param string $key
     * @return string
     */
    public function getSecureLink(string $key): string
    {
        return Storage::disk($this->disk)->temporaryUrl($key, now()->addDays(7));
    }

    /**
     * @param string $originalName
     * @param string $alias
     * @return string
     */
    public function makeFileName(string $originalName, string $alias = null): string
    {
        return $alias ? $alias . '/' . uniqid() . '/' . $originalName :
            uniqid() . '/' . $originalName;
    }

    /**
     * @param array $data
     * @return File|null
     */
    public function upload(array $data): ?File
    {
        $fileModel = null;
        if (isset($data['file']) && $data['file'] instanceof UploadedFile) {
            $fileNameModified = $fileSizeModified = $modifiedFilePath = null;
            $file = $data['file'];
            $dateAlias = $this->addYearToAlias ? '/' . date('Y') : '';
            $dateAlias .= $this->addMonthToAlias ? '/' . date('m') : '';
            $fileSize = filesize($file->path());
            $fileName = $this->makeFileName(
                $file->getClientOriginalName(),
                ConstantHelper::FILE_ALIAS_FILES . $dateAlias
            );
            if ($this->uploadFile($file->path(), $fileName)) {
                $allowedImageMimeTypes = ['image/jpeg', 'image/jpg', 'image/pjpeg',
                    'image/webp', 'image/png', 'image/gif'];
                $mimeType = mime_content_type($file->path());
                if (in_array($mimeType, $allowedImageMimeTypes)) {
                    $imageService = new ImageService;
                    $modifiedFilePath = $imageService->resizeImage(
                        $file->path(),
                        ConstantHelper::THUMB_IMAGE_WIDTH_200,
                        ConstantHelper::THUMB_IMAGE_HEIGHT_200
                    );
                    $fileSizeModified = filesize($modifiedFilePath);
                    if (is_writable($modifiedFilePath)) {
                        $fileNameModified = $this->makeFileName(
                            $file->getClientOriginalName(),
                            ConstantHelper::FILE_ALIAS_FILES . $dateAlias
                        );
                        $this->uploadFile($modifiedFilePath, $fileNameModified);
                        unlink($modifiedFilePath);
                    }
                }

                $fileModel = File::create(
                    [
                        'url' => $fileName,
                        'file_size' => $fileSize,
                        'url_modified' => $fileNameModified,
                        'file_size_modified' => $fileSizeModified,
                    ]
                );
            }
            if (is_writable($file->path())) {
                unlink($file->path());
            }
            if ($modifiedFilePath && is_writable($modifiedFilePath)) {
                unlink($modifiedFilePath);
            }
        }

        return $fileModel;
    }
}
