<?php

namespace App\Http\Requests\Api\Csv;

use App\Http\Requests\Api\Receiving\ReceivingList;

class ReceivingExport extends ReceivingList
{
    /**
     * Determine if the user is authorized to make this request.
     *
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
            'sort' => ['string', 'in:' . implode(',', self::$sortArr)],
        ];
    }
}
