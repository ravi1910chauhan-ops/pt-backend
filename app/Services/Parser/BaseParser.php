<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Parser;

use App\Services\Auth\CreateUserService;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ConstantHelper;
use App\Services\Image\ImageService;
use Illuminate\Support\Arr;
use App\Models\Image\Image;
use App\Services\Image\ImageRelationService;
use App\Models\Image\ImageRelation;
use App\Services\Parser\DataParserService;
use App\Models\Auth\User;
use App\Models\Item\Item;

/**
 * Class SellercloudService
 * @SuppressWarnings(PHPMD)
 */
class BaseParser
{
    public const DEFAULT_CREATED_BY_ID = 1;
    public const DEFAULT_WAREHOUSE_ID = 10;
    
    public $config = [];
    public $parser;
    
    /**
     * @param DataParserService|null $service
     */
    public function __construct(?DataParserService $service = null)
    {
        if ($service) {
            $this->parser = $service;
        }
    }

    /**
     * @param string $value
     * @return string
     */
    public function filterPhoneNumber(string $value): string
    {
        return str_replace(['(', ')', ' ', '-'], '', $value);
    }
    
    /**
     * @param string $value
     * @return string
     */
    public function filterPhoneUSA(string $value): string
    {
        if (empty($value)) {
            return $value;
        }
        return $value = '+1' . $value;
    }
    
    /**
     * @param string|null $value
     * @return string
     */
    public function filterGenerateUserId(?string $value): string
    {
        $service = new CreateUserService;
        return  (string)$service->generateUniqId();
    }
    
    /**
     * @param string|null $value
     * @return string
     */
    public function filterGenerateUserPassword(?string $value): string
    {
        return (string) Hash::make(substr(md5((string)mt_rand()), 0, 7));
    }
    
    /**
     * @param string|null $value
     * @return string
     */
    public function filterUpc(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }
        return str_replace(['"', '=', '(', ')', ' ', '-'], '', $value);
    }
    
    /**
     * @param string|null $value
     * @return float|null
     */
    public function filterWeight(?string $value): ?float
    {
        if (empty($value)) {
            return null;
        }
        return floatval(preg_replace("/[^0-9]/", '', $value));
    }
    
    /**
     * @param string|null $value
     * @return string|null
     */
    public function filterDimension(?string $value): ?string
    {
        if (empty($value)) {
            return $value;
        }
        $chars = explode('x', (string) strtolower($value));
        if (count($chars) !== 3) {
            return $value;
        }
        $d1 = preg_replace("/[^0-9.]/", '', $chars[0]);
        $d2 = preg_replace("/[^0-9.]/", '', $chars[1]);
        $d3 = preg_replace("/[^0-9.]/", '', $chars[2]);

        return $d1 . ' - ' . $d2 . ' - ' . $d3;
    }
    
    /**
     * @param string|null $value
     * @param array $params
     * @return void
     */
    public function filterUploadImage(
        ?string $value,
        array $params
    ): void {
        $model = Arr::get($params, 'model');
        if ($model instanceof Item) {
            $data = Arr::get($params, 'data');
            $dataIndex = Arr::get($params, 'dataIndex');
            $imageSource = Arr::get($params, 'relation.source');
            if ($dataIndex !== null && $imageSource !== null && $model !== null &&
                    $data !== null && $dataIndex !== null) {
                $imageService = new ImageService;
                $filePath = $imageSource . trim($data[$dataIndex], '/ ');
                $pathinfo = pathinfo($filePath);
                $extension = Arr::get($pathinfo, 'extension');
                $fileName = 'import_data_tmp.'.$extension;
                $tempFilePath = $imageService->getTemporaryDirectory() . DIRECTORY_SEPARATOR . $fileName;

                try {
                    $parts = parse_url($filePath);
                    $path_parts = array_map('rawurldecode', explode('/', $parts['path']));
                    $filePath = $parts['scheme'] . '://' . $parts['host'] .
                        implode('/', array_map('rawurlencode', $path_parts));
                    if (file_put_contents($tempFilePath, file_get_contents($filePath)) && is_writable($tempFilePath)) {
                        $imageRelationService = new ImageRelationService;
                        $imageUrl = $childImageUrl = null;
                        $childFilePath = $imageService->resizeImage(
                            $tempFilePath,
                            ConstantHelper::THUMB_IMAGE_WIDTH_200,
                            ConstantHelper::THUMB_IMAGE_HEIGHT_200
                        );
                        if (is_writable($childFilePath)) {
                            $fileName = $imageService->makeFileName($childFilePath, ConstantHelper::FILE_ALIAS_ITEMS);
                            $imageService->uploadImage(
                                $childFilePath,
                                $fileName,
                                ['ACL' => ConstantHelper::ACL_PUBLIC_READ]
                            );
                            $childImageUrl = $fileName;
                            unlink($childFilePath);
                        }

                        if (is_writable($tempFilePath)) {
                            $fileName = $imageService->makeFileName($tempFilePath, ConstantHelper::FILE_ALIAS_ITEMS);
                            $imageService->uploadImage(
                                $tempFilePath,
                                $fileName,
                                ['ACL' => ConstantHelper::ACL_PUBLIC_READ]
                            );
                            $imageUrl = $fileName;
                            unlink($tempFilePath);
                        }


                        $fullImage = Image::create(
                            [
                                'url' => $imageUrl,
                            ]
                        );

                        $childImage = Image::create(
                            [
                                'url' => $childImageUrl,
                                'parent_id' => $fullImage->id,
                            ]
                        );

                        if ($fullImage && $childImage && $model) {
                            $imageRelationService->create(ImageRelation::MODEL_ITEM, $model->id, $fullImage->id);
                        }
                    }
                } catch (\Exception $ex) {
                    $this->parser->errors[] = [
                        'data' => implode(';', $data),
                        'error' => 'Cannot upload image: '.$data[$dataIndex],
                    ];
                }
            }
        }
    }
    
    /**
     * @param string|null $value
     * @param array $params
     * @return void
     */
    public function filterBuildUpcUrl(
        ?string $value,
        array $params
    ): void {
        $model = Arr::get($params, 'model');
        $source = Arr::get($params, 'relation.source');
        if ($model !== null && $source !== null) {
            $model->update(['upc_url' => $source . $model->upc]);
        }
    }
    
    /**
     * @param string|null $value
     * @return string|null
     */
    public function filterBuyerIdByUserId(?string $value): ?string
    {
        if (empty($value)) {
            return $value;
        }
        $user = User::where('uid', (int)$value)->first();
        if ($user) {
            return (string)$user->id;
        }
        return $value;
    }
    
    /**
     * @param string|null $value
     * @return string|null
     */
    public function filterString(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }
        return str_replace(['"', '='], '', $value);
    }
    
    /**
     * @param string|null $value
     * @return float|null
     */
    public function filterFloat(?string $value): ?float
    {
        return $value ? floatval($value) : null;
    }
    
    /**
     * @param string|null $value
     * @return bool|null
     */
    public function filterBool(?string $value): ?bool
    {
        if (boolval($value) == true) {
            return true;
        }
        if (boolval($value) == false) {
            return false;
        }
        return null;
    }
    
    /**
     * @param string|null $value
     * @return bool|null
     */
    public function filterBoolStrict(?string $value): ?bool
    {
        return boolval($value) == true ? true : false;
    }
    
    /**
     * @param string|null $value
     * @return int|null
     */
    public function filterInteger(?string $value): ?int
    {
        return $value ? intval($value) : null;
    }

    /**
     * @param string|null $value
     * @return int|null
     */
    public function filterDefaultCreatedById(?string $value): ?int
    {
        return self::DEFAULT_CREATED_BY_ID;
    }
    
    /**
     * @param string|null $value
     * @return int|null
     */
    public function filterDefaulWarehouseId(?string $value): ?int
    {
        return self::DEFAULT_WAREHOUSE_ID;
    }
    
    /**
     * @param string|null $value
     * @return string|null
     */
    public function filterItemIdBySku(?string $value): ?string
    {
        if (empty($value)) {
            return $value;
        }
        $model = Item::where('sku', $value)->first();
        if ($model) {
            return (string)$model->id;
        }
        return $value;
    }
    
    /**
     * @param string|null $value
     * @return int|null
     */
    public function filterIntegerZero(?string $value): ?int
    {
        return $value ? intval($value) : 0;
    }

    /**
     * @param string|null $value
     * @return int|null
     */
    public function filterCurrentTimestamp(?string $value): ?int
    {
        return time();
    }
}
