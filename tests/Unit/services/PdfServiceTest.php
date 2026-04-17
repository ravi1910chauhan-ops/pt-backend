<?php

namespace Tests\Unit\services;

use App\Models\Invoice\Invoice;
use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;
use App\Services\Pdf\PdfService;
use Tests\TestCase;

class PdfServiceTest extends TestCase
{
    public function testAll()
    {
        $this->seed();
        $payment = Payment::factory()->create();
        $invoice = Invoice::factory()->create();
        $receipt = Receipt::factory()->create();
        $service = new PdfService();

        $result = $service->exportCheck($payment);
        $this->assertNotNull($result);

        $result = $service->exportItemsCheck([$payment], 'test');
        $this->assertNotNull($result);

        $result = $service->exportPackageSlip($invoice);
        $this->assertNotNull($result);

        $result = $service->exportInvoice($invoice);
        $this->assertNotNull($result);

        $result = $service->exportReceipt($receipt);
        $this->assertNotNull($result);
    }
}
