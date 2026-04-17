<?php

namespace App\Http\Requests\Api\ReturnTask;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\ReturnTaskItemQuantity;
use App\Http\Rules\ReturnTaskItemType;
use App\Http\Rules\ReturnTaskSerial;
use App\Models\ReturnTask\ReturnTaskItem;
use Illuminate\Validation\Rule;

class ReturnTaskCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'receiptId' => [
                'required',
                'integer',
                Rule::exists('receipts', 'id'),
                Rule::unique('return_tasks', 'receipt_id'),
            ],
            'items' => [
                'nullable',
                'array',
                'filled',
                new ReturnTaskItemType(),
                new ReturnTaskSerial(),
                new ReturnTaskItemQuantity(),
            ],
            'items.*.itemId' => [
                'nullable',
                'required_if:items.*.type,' . ReturnTaskItem::TYPE_INACTIVE . ',' . ReturnTaskItem::TYPE_DAMAGE .
                ',' . ReturnTaskItem::TYPE_BUYER_REQUEST,
                'integer',
                Rule::exists('items', 'id'),
            ],
            'items.*.type' => [
                'required',
                'integer',
                'in:' . implode(',', ReturnTaskItem::TYPES),
            ],
            'items.*.serials' => [
                'nullable',
                'array',
                Rule::exists('return_task_item_serials', 'id'),
            ],
            'items.*.quantity' => [
                'required_if:items.*.type,' . ReturnTaskItem::TYPE_INACTIVE . ',' . ReturnTaskItem::TYPE_DAMAGE . ','
                . ReturnTaskItem::TYPE_BUYER_REQUEST,
                'integer',
                'nullable',
                ConstantHelper::INT_MAX_100000,
            ],
            'items.*.files' => [
                'nullable',
                'array',
                'max:10',
                Rule::exists('files', 'id')
            ],
            'items.*.description' => [
                'required_if:items.*.type,' . ReturnTaskItem::TYPE_DAMAGE . ','
                . ReturnTaskItem::TYPE_WRONG . ',' . ReturnTaskItem::TYPE_BUYER_REQUEST,
                'nullable',
                'string',
                ConstantHelper::INT_MIN_1,
                ConstantHelper::STRING_MAX_255,
            ],
        ];
    }
}
