<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Services\TrackingMore\TrackingMore;
use Illuminate\Support\Facades\App;

/**
 * Class TrackingNumberExists
 *
 * @package App\Http\Rules
 */
class TrackingNumberExists implements ValidationCodeRule
{

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (App::runningUnitTests()) {
            return true;
        }
        $service = new TrackingMore(config('tracking'));
        $notFoundTrackingNumbers = $service->getNotFoundTrackingNumbers([$value]);
        if (array_search($value, $notFoundTrackingNumbers) !== false) {
            return false;
        }
        
        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.tracking_not_found');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.tracking_not_found';
    }
}
