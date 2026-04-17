<?php

namespace App\Http\Requests\Api\RmaTracking;

use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\RmaTrackingNumberReceived;

class RmaTrackingCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'trackingNumber' => [
                'required',
                'string',
                'min:8',
                'max:40',
                'alpha_num',
                new RmaTrackingNumberReceived()
            ]
        ];
    }
}
