<?php

namespace App\Http\Requests\Api\TrackingNumber;

use App\Http\Requests\Api\FormRequest;

class RejectTrackingNumber extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:tracking_numbers,id'],
            'reject' => ['required', 'boolean'],
        ];
    }
}
