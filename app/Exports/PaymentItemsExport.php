<?php

namespace App\Exports;

use App\Models\Payment\Payment;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

class PaymentItemsExport implements FromView
{
    use Exportable;

    /**
     * @var mixed
     */
    private mixed $items;

    /**
     * @param Payment $payment
     */
    public function __construct(mixed $items)
    {
        $this->items = $items;
    }

    /**
     * @return View
     */
    public function view(): View
    {
        return view('xlsx.paymentItems', [
            'payment' => isset($this->items[0]) ? $this->items[0] : new Payment,
            'items' => $this->items,
        ]);
    }
}
