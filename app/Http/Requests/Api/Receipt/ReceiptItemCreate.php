<?php

namespace App\Http\Requests\Api\Receipt;

use App\Http\Requests\Api\FormRequest;

class ReceiptItemCreate extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'upc' => ['string', 'required', 'digits_between:11,15', 'unique:items,upc'],
            'sync' => ['bool', 'nullable'],
        ];
    }
}
