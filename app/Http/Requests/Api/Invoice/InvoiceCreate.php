<?php

namespace App\Http\Requests\Api\Invoice;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\SerialEntity;
use App\Http\Rules\WarehouseExistsAndEnabled;
use App\Http\Rules\WholesaleBuyer;
use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use Illuminate\Validation\Rule;
use App\Http\Rules\MaxInventoryQuantity;
use App\Http\Rules\ZeroInventoryQuantity;
use Illuminate\Support\Facades\Auth;

class InvoiceCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $user = Auth::user();
        return [
            'status' => ['integer', 'required', 'in:' . implode(',', Invoice::$statues)],
            'dueDate' => ['integer', 'nullable', 'min:0', ConstantHelper::MYSQL_INT_UNSIGNED_MAX],
            'warehouseId' => ['required', 'bail', 'integer', new WarehouseExistsAndEnabled()],
            'buyerId' => [
                'integer',
                'required',
                new WholesaleBuyer(),
            ],
            'notes' => [
                'string', 'nullable', ConstantHelper::STRING_MAX_2048,
            ],
            'trackingNumbers' => [
                'bail',
                Rule::requiredIf(
                    function () {
                        return $this->input('status') != Invoice::STATUS_SALES_ORDER &&
                            empty($this->item->sync_id);
                    }
                ),
                'array',
                Rule::exists('invoice_tracking_numbers', 'id'),
            ],
            'items' => ['required', 'array', 'filled'],
            'items.*.itemId' => [
                'required',
                'integer',
                'bail',
                Rule::exists('items', 'id')->whereIn(
                    'status',
                    $user->isAdmin() || $user->isManager() ?
                    [Item::STATUS_ENABLED, Item::STATUS_DISABLED] : [Item::STATUS_ENABLED]
                ),
                new ZeroInventoryQuantity(
                    (int)$this->input('warehouseId'),
                    $this->input('items'),
                    $this->item,
                    (int)$this->input('status'),
                ),
            ],
            'items.*.serials' => ['nullable',
                'bail',
                'array',
                Rule::exists('serials', 'id'),
                new SerialEntity(SerialEntity::ENTITY_INVOICE)
            ],
            'items.*.quantity' => [
                'required', 'integer', ConstantHelper::INT_MIN_1, ConstantHelper::INT_MAX_100000,
            ],
            'items.*.price' => [
                'required', 'numeric', ConstantHelper::MIN_ZERO, ConstantHelper::NUMERIC_MAX_MILLION,
            ],
        ];
    }
}
