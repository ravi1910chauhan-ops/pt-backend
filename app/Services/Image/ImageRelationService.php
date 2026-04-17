<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Image;

use App\Models\Image\ImageRelation;
use App\Models\Item\Item;
use App\Services\Sellercloud\SyncStatus;

/**
 * Class ImageRelationService
 * @package App\Services\Image
 */
class ImageRelationService
{
    /**
     * @param int $model
     * @param int $modelId
     * @param $imageId
     * @return bool
     */
    public function create(int $model, int $modelId, $imageId): bool
    {
        if (!in_array($model, ImageRelation::$models)) {
            return false;
        }

        $imageRelation = ImageRelation::where(['model' => $model, 'model_id' => $modelId])->first();
        $item = Item::where(['id' => $modelId])->first();

        if ($imageId === null) {
            if ($imageRelation) {
                $imageRelation->delete();
                // if image was deleted
                $item->sync_images_status = SyncStatus::SYNC_REQUIRED;
                $item->updateQuietly();
            }

            return false;
        }

        if ($imageRelation) {
            // if image has changed
            if ($imageId != $imageRelation->image_id) {
                $item->sync_images_status = SyncStatus::SYNC_REQUIRED;
                $item->updateQuietly();
            }
            $imageRelation->update(['image_id' => $imageId]);
        } else {
            ImageRelation::create(
                [
                    'model' => $model,
                    'model_id' => $modelId,
                    'image_id' => $imageId,
                ]
            );
            // if new image was added
            $item->sync_images_status = SyncStatus::SYNC_REQUIRED;
            $item->updateQuietly();
        }

        return true;
    }
}
