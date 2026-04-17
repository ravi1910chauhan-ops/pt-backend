<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\SavedReply;

use App\Models\SavedReply\SavedReply;
use Illuminate\Support\Arr;

/**
 * Class SavedReplyService
 * @package App\Services\SavedReply
 */
class SavedReplyService
{
    /**
     * @param array $data
     * @return SavedReply
     */
    public function create(array $data): SavedReply
    {
        /** @var SavedReply $savedReply */
        $savedReply = SavedReply::query()->create(
            [
                'name' => Arr::get($data, 'name'),
                'message' => Arr::get($data, 'message'),
            ]
        );

        return $savedReply;
    }

    /**
     * @param SavedReply $savedReply
     * @param array $data
     * @return SavedReply
     */
    public function update(SavedReply $savedReply, array $data): SavedReply
    {
        $savedReply->name = Arr::get($data, 'name');
        $savedReply->message = Arr::get($data, 'message');
        $savedReply->save();

        return $savedReply;
    }

    /**
     * @param SavedReply $savedReply
     * @return bool|null
     */
    public function delete(SavedReply $savedReply): ?bool
    {
        return $savedReply->delete();
    }
}
