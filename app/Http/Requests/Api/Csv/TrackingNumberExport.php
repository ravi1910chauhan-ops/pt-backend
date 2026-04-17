<?php

namespace App\Http\Requests\Api\Csv;

use App\Http\Requests\Api\TrackingNumber\TrackingNumberList;

class TrackingNumberExport extends TrackingNumberList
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
            'sort' => ['string', 'in:' . implode(',', self::$sortArr)],
            'search' => ['string', 'nullable'],
        ];
    }
}
