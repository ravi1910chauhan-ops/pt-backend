<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\ReturnTask\ReturnTask;
use App\Services\ReturnTask\ReturnTaskStatusService;

/**
 * Class CanChangePaymentStatus
 *
 * @package App\Http\Rules
 */
class CanChangeReturnTaskStatus implements ValidationCodeRule
{
    private ?ReturnTask $returnTask;

    /**
     * @param ReturnTask|null $returnTask
     */
    public function __construct(?ReturnTask $returnTask)
    {
        $this->returnTask = $returnTask;
    }

    /**
     * @param $attribute
     * @param $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        return (new ReturnTaskStatusService())->canChangeStatus($this->returnTask, $value);
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.can_change_return_task_status');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.return_task_change_status';
    }
}
