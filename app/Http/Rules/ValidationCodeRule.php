<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use Illuminate\Contracts\Validation\Rule;

/**
 * Interface ValidationCodeRule
 * @package App\Http\Rules
 */
interface ValidationCodeRule extends Rule
{
    /**
     * @return string
     */
    public static function getValidationErrorKey();
}
