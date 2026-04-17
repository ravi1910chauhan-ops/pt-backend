<?php

namespace App\Exports;

use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class ReceivingExport extends StringValueBinder implements FromView, WithCustomValueBinder
{
    use Exportable;

    /**
     * @var $receipts
     */
    private mixed $receipts;

    /**
     * @param Receipt $receipts
     */
    public function __construct(mixed $receipts)
    {
        $this->receipts = $receipts;
    }

    /**
     * @return View
     */
    public function view(): View
    {
        return view('xlsx.receipt', [
            'receipts' => $this->receipts
        ]);
    }
}
