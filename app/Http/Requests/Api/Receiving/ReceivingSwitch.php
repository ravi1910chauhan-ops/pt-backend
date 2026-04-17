<?php

namespace App\Http\Requests\Api\Receiving;

use App\Http\Requests\Api\FormRequest;
use App\Services\Receipt\ReceiptService;

class ReceivingSwitch extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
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
            'property' => [
                'required',
                'integer',
                'in:' . implode(',', [ReceiptService::VOID_FLAG, ReceiptService::ACTIVE_FLAG])
            ],
            'value' => ['required', 'boolean'],
        ];
    }
}
