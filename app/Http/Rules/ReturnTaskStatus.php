<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\ReturnTask\ReturnTask;

/**
 * Class ReturnTaskStatus
 *
 * @package App\Http\Rules
 */
class ReturnTaskStatus implements ValidationCodeRule
{

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $result = ReturnTask::whereIn('id', $value)
            ->whereIn(
                'status',
                [
                    ReturnTask::STATUS_TICKET,
                    ReturnTask::STATUS_HOLD,
                    ReturnTask::STATUS_LABEL,
                    ReturnTask::STATUS_SENT
                ]
            )->get();

        return count($result) == 0;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.return_task_status_bulk');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.return_task_status_bulk';
    }
}
