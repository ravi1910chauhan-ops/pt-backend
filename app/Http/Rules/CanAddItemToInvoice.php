<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Item\Item;
use Illuminate\Support\Facades\Auth;

/**
 * Class CanAddItemToInvoice
 *
 * @package App\Http\Rules
 */
class CanAddItemToInvoice implements ValidationCodeRule
{
    
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $user = Auth::user();
        $model = Item::where('id', $value)->first();
        if ($model && $model->status == Item::STATUS_DISABLED &&
            !$user->isAdmin() && !$user->isManager()) {
            return false;
        }
        
        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.can_add_inactive_item');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.can_add_inactive_item';
    }
}
