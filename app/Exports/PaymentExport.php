<?php

namespace App\Exports;

use App\Models\Payment\Payment;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

class PaymentExport implements FromView
{
    use Exportable;

    /**
     * @var Payment
     */
    private Payment $payment;

    /**
     * @param Payment $payment
     */
    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }

    /**
     * @return View
     */
    public function view(): View
    {
        return view('xlsx.payment', [
            'payment' => $this->payment
        ]);
    }
}
