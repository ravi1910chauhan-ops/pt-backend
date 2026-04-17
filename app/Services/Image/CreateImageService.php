<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Image;

use App\Exceptions\GeneralException;
use App\Models\Image\Image;
use Exception;
use Illuminate\Http\UploadedFile;
use App\Helpers\ConstantHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Class CreateImageService
 * @package App\Services\Image
 */
class CreateImageService
{
    private string $imageUrl = '';
    private string $childImageUrl = '';

    private ImageService $imageService;
    private int|false $fileSize;
    private int|false $childFileSize;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * @param array $data
     * @return Image
     * @throws GeneralException
     */
    public function create(array $data): Image
    {
        if (isset($data['imageFile']) && $data['imageFile'] instanceof UploadedFile) {
            $file = $data['imageFile'];
            $childFilePath = $this->imageService->resizeImage(
                $file->path(),
                ConstantHelper::THUMB_IMAGE_WIDTH_200,
                ConstantHelper::THUMB_IMAGE_HEIGHT_200
            );
            if (is_writable($childFilePath)) {
                $fileName = $this->imageService->makeFileName($childFilePath, ConstantHelper::FILE_ALIAS_ITEMS);
                $this->imageService->uploadImage($childFilePath, $fileName, ['ACL' => ConstantHelper::ACL_PUBLIC_READ]);
                $this->childImageUrl = $fileName;
                $this->childFileSize = filesize($childFilePath);
                unlink($childFilePath);
            }

            if (is_writable($file->path())) {
                $fileName = $this->imageService->makeFileName($file->path(), ConstantHelper::FILE_ALIAS_ITEMS);
                $this->imageService->uploadImage($file->path(), $fileName, ['ACL' => ConstantHelper::ACL_PUBLIC_READ]);
                $this->imageUrl = $fileName;
                $this->fileSize = filesize($file->path());
                unlink($file->path());
            }
        }

        DB::beginTransaction();

        $fullImage = Image::create(
            [
                'url' => $this->imageUrl,
                'file_size' => $this->fileSize,
            ]
        );

        $childImage = Image::create(
            [
                'url' => $this->childImageUrl,
                'parent_id' => $fullImage->id,
            ]
        );

        if ($fullImage && $childImage) {
            $fullImage->update([
                'url_modified' => $childImage->url,
                'file_size_modified' => $this->childFileSize,
            ]);
            DB::commit();

            return $fullImage;
        }

        DB::rollBack();
        throw new GeneralException(__('exceptions.backend.access.images.create_error'));
    }

    /**
     * @param array $imageUrls
     * @return UploadedFile|null
     */
    public function downloadImage(array $imageUrls): ?UploadedFile
    {
        foreach ($imageUrls as $imageUrl) {
            $fileInfo = pathinfo($imageUrl);
            try {
                $fileContent = file_get_contents($imageUrl);
            } catch (Exception $e) {
                continue;
            }
            $filePath = storage_path() . '/temp/' . $fileInfo['basename'];
            File::put($filePath, $fileContent);
            return new UploadedFile($filePath, $fileInfo['basename']);
        }

        return null;
    }
}
