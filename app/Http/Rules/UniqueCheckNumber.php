<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use Illuminate\Support\Facades\DB;

/**
 * Class UniqueCheckNumber
 *
 * @package App\Http\Rules
 */
class UniqueCheckNumber implements ValidationCodeRule
{
    private mixed $type;
    private mixed $item;

    /**
     * @param mixed $type
     */
    public function __construct(
        mixed $type,
        mixed $item
    ) {
        $this->type = $type;
        $this->item = $item;
    }
    
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $request = DB::table('payments')
            ->where('check_number', '=', $value)
            ->where('type', '=', $this->type);
        if (!empty($this->item)) {
            $request->where('id', '!=', $this->item->id);
        }
                
        $result = $request->first();

        return !$result;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.unique_not_current');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.unique_not_current';
    }
}
