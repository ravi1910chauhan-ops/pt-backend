<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Receipt\Receipt;
use App\Models\Warehouse\Warehouse;
use App\Validators\ErrorList;

class ConfigController extends Controller
{
    /**
     * @return array
     */
    public function __invoke(): array
    {
        $errors = [];
        foreach (ErrorList::VALIDATOR_ERRORS as $messageKey => $code) {
            $errors[$code] = trans($messageKey);
        }

        return [
            'version' => [
                'major' => 0,
                'minor' => 1,
                'patch' => 1,
                'commit' => null,
            ],
            'parameters' => [
                'warehouses' => Warehouse::all()->pluck('warehouse_id')->toArray(),
                'deliveryMethods' => Receipt::$deliveryMethods,
                'receiptTypes' => Receipt::$receiptTypes,
                'logoDark' => Config('app.logoDark'),
                'logoShort' => Config('app.logoShort'),
                'logoLight' => Config('app.logoLight'),
                'supportEmail' => Config('app.supportEmail'),
                'logoCompany' => Config('app.logoCompany'),
                'logoInvoice' => Config('app.logoInvoice'),
                'companyAddress' => Config('app.companyAddress'),
            ],
            'errors' => $errors,
        ];
    }
}
