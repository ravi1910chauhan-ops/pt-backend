<?php

namespace App\Http\Requests\Api\Invoice;

use App\Http\Requests\Api\FormRequest;

class InvoiceDelete extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:invoices,id'],
        ];
    }
}
