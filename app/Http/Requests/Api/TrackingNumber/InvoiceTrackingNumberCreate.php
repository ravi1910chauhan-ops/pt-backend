<?php

namespace App\Http\Requests\Api\TrackingNumber;

use App\Http\Requests\Api\FormRequest;
use App\Validators\ErrorList;
use Illuminate\Validation\Rule;

class InvoiceTrackingNumberCreate extends FormRequest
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
            'trackingNumber' => ['alpha_num', 'min:8', 'max:40',
                Rule::unique('tracking_numbers', 'tracking_number')
                    ->where(function ($query) {
                        // There is an issue when user adds tracking number to receipt but do not save the receipt
                        // tracking numbers will steel be saved in database but is not used anywhere
                        // maybe it is better to remove such tracking numbers by cron job
                        // but for now we should omit them in validation of invoice receipts
                        $query->whereRaw('!(created_from_receipt=1 AND receipt_id IS NULL)');
                    }),
                Rule::unique('invoice_tracking_numbers', 'tracking_number')
                    ->whereNotNull('invoice_id'),
            ]
        ];
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'trackingNumber.unique' => ErrorList::createErrorMessage(
                ErrorList::UNIQUE_INVALID,
                [
                    'attribute' => 'Tracking number',
                    'value' => $this->trackingNumber,
                ],
                'upc'
            ),
        ];
    }
}
