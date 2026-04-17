<?php

namespace App\Http\Requests\Api\Receipt;

use App\Http\Requests\Api\FormRequest;

class ReceiptDealCreate extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'receipt_id' => ['required', 'exists:receipts,id'],
            'deal_id'    => ['required', 'exists:deals,id'],
            'cost'       => ['nullable', 'numeric'],
            'commission' => ['nullable', 'numeric'],
        ];
    }
}
