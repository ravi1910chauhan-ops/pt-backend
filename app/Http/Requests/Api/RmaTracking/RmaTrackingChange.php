<?php

namespace App\Http\Requests\Api\RmaTracking;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;

class RmaTrackingChange extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'notes' => ['bail', 'string', ConstantHelper::STRING_MAX_255, 'nullable']
        ];
    }
}
