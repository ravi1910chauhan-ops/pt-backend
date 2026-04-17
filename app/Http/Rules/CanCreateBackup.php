<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use Illuminate\Support\Facades\DB;

/**
 * Class CanCreateBackup
 *
 * @package App\Http\Rules
 */
class CanCreateBackup implements ValidationCodeRule
{

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $beginOfDay = strtotime('today', time());
        $endOfDay   = strtotime('tomorrow', $beginOfDay) - 1;
        $model = DB::table('migrations')
            ->whereBetween('created_at', [$beginOfDay, $endOfDay])->first();

        return !$model;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.can_create_backup');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.can_create_backup';
    }
}
