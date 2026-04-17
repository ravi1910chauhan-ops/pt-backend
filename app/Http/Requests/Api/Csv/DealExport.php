<?php

namespace App\Http\Requests\Api\Csv;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\Deal\DealList;

class DealExport extends DealList
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sort' => ['string', 'in:' . implode(',', self::$sortArr)],
            'search' => ['string', 'nullable'],
            'status' => ['integer', 'nullable'],

            // 'location' => ['string', 'nullable'],
            // 'startDate' => ['string', 'nullable'],
            // 'endDate' => ['string', 'nullable'],
            // 'flag' => ['string', 'nullable'],
            // 'active' => ['nullable'],
            // 'onSale' => ['nullable'],
            // 'inStore' => ['nullable'],
            // 'store' => ['nullable'],
            // 'createdAt' => ['nullable'],
            // 'hasCost' => ['nullable'],
            // 'hasCommission' => ['nullable'],
            // 'dealIds' => ['nullable'],
        ];
    }
}
