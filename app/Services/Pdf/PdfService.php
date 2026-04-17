<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Pdf;

use App\Helpers\ConstantHelper;
use App\Helpers\NumberHelper;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;
use App\Services\Geo\GeoService;
use App\Services\Image\ImageService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use NumberFormatter;
use TCPDF;
use TCPDF_FONTS;

/**
 * Class PdfService
 * @package App\Services\Pdf
 */
class PdfService
{
    private string $filePath = '';

    public function __construct()
    {
        $this->filePath = base_path() . DIRECTORY_SEPARATOR . config('app.imageTemporaryDirectory')
            . DIRECTORY_SEPARATOR;
    }

    /**
     * @param Receipt $receipt
     * @return string|null
     */
    public function exportReceipt(Receipt $receipt): ?string
    {
        $pdf = PDF::loadView('pdf.receipt', ['data' => $receipt]);
        $fileName = 'receipt_' . $receipt->id;
        $pdf->save($this->filePath . $fileName . '.pdf');
        return $this->uploadPdf($fileName);
    }

    /**
     * @param Invoice $invoice
     * @return string|null
     */
    public function exportInvoice(Invoice $invoice): ?string
    {
        $pdf = PDF::loadView('pdf.invoice', ['data' => $invoice]);
        $fileName = 'invoice_' . $invoice->id;
        $pdf->save($this->filePath . $fileName . '.pdf');
        return $this->uploadPdf($fileName);
    }

    /**
     * @param Item $item
     * @return string|null
     */
    public function exportBarcode(Item $item): ?string
    {
        $fileName = ExportTrait::removeRestrictedChars('Label SKU ' . $item->sku . ' ' . Carbon::now()
                ->format('Y-m-d'));
        $pdf = new TCPDF(
            'album',
            'mm',
            [108, 54],
            true,
            'UTF-8',
            false
        );

        $pdf->setAutoPageBreak(false);

        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->AddPage();
        $pdf->setFontSize(8);
        $imageUrl = $item->imageRelation ? ImageService::getLink($item->imageRelation->image->child->url) : null;
        if ($imageUrl) {
            $pdf->Image($imageUrl, 14, 13, 15, 15);
        } else {
            $pdf->Rect(14, 13, 15, 15, 'F', '', array(196, 196, 196));
        }
        $pdf->setXY(31, 15, true);
        $pdf->Cell(0, 0, 'SKU: ' . $item->sku, 0, 1, 'L', 0, '', 0);

        if ($item->model) {
            $pdf->setXY(31, 19, true);
            $pdf->Cell(0, 0, 'MODEL: ' . $item->model, 0, 1, 'L', 0, '', 0);
        }

        $hasBoxStr = $item->boxType || $item->box_quantity || $item->box_weight;
        if ($hasBoxStr) {
            $boxTextStr = $this->getBoxTextStr($item);
            $pdf->MultiCell(0, 0, $boxTextStr, 0, 1, false, 0, 13, 30);
        }

        if ($item->upc) {
            $upcYPos = $item->model ? 23 : 19;
            $pdf->setXY(31, $upcYPos, true);
            $pdf->Cell(0, 0, 'UPC: ' . $item->upc, 0, 1, 'L', 0, '', 0);

            $pdf->write1DBarcode(
                $item->upc,
                'C128A',
                14,
                $hasBoxStr ? 38 : 34,
                null,
                12,
                0.8,
                [],
                'N'
            );
        }
        $pdf->output($this->filePath . $fileName . '.pdf', 'F');
        return $this->uploadPdf($fileName);
    }

    /**
     * @param Invoice $invoice
     * @return string|null
     */
    public function exportPackageSlip(Invoice $invoice): ?string
    {
        $pdf = PDF::loadView('pdf.invoicePackageSlip', ['data' => $invoice]);
        $fileName = 'invoice_' . $invoice->id;
        $pdf->save($this->filePath . $fileName . '.pdf');
        return $this->uploadPdf($fileName);
    }

    /**
     * @param Payment $payment
     * @return string|null
     */
    public function exportCheck(Payment $payment): ?string
    {

        $fileName = $payment->created_at->format('m-d-Y') . ' ' . Payment::getTypeName($payment->type)
            . (!empty($payment->user->fullName()) ? ' ' . $payment->user->fullName() : '');
        $pdf = new TCPDF(
            PDF_PAGE_ORIENTATION,
            'px',
            [1734, 2245],
            true,
            'UTF-8',
            false
        );
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf = $this->prepareCheckPdf($pdf, $payment);
        $pdf->output($this->filePath . $fileName . '.pdf', 'F');
        return $this->uploadPdf($fileName);
    }

    /**
     * @param string $fileName
     * @return string|null
     */
    private function uploadPdf(string $fileName = ''): ?string
    {
        $outputFileName = strlen($fileName) > 0 ? $fileName . '.pdf' : uniqid() . '.pdf';
        $outputPath = $this->filePath . $outputFileName;
        $s3Upload = Storage::disk('s3')
            ->put($outputFileName, file_get_contents($outputPath), ['ACL' => ConstantHelper::ACL_PUBLIC_READ]);
        unlink($outputPath);
        if ($s3Upload) {
            return ImageService::getLink($outputFileName);
        } else {
            return null;
        }
    }

    /**
     * @param mixed $items
     * @param string $fileName
     * @return string|null
     */
    public function exportItemsCheck(mixed $items, string $fileName): ?string
    {
        $pdf = new TCPDF(
            PDF_PAGE_ORIENTATION,
            'px',
            [1734, 2245],
            true,
            'UTF-8',
            false
        );
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        foreach ($items as $item) {
            $pdf = $this->prepareCheckPdf($pdf, $item);
        }
        $pdf->output($this->filePath . $fileName . '.pdf', 'F');
        return $this->uploadPdf($fileName);
    }

    /**
     * @param Payment $payment
     * @return TCPDF
     */
    private function prepareCheckPdf(TCPDF $pdf, Payment $payment): TCPDF
    {
        $formatter = new NumberFormatter(locale_get_default(), NumberFormatter::SPELLOUT);
        // before making floor and number format operations it should be converted to float
        $payment->amount = floatval($payment->amount);
        $wholeAmount = floor($payment->amount);
        $decimalAmount = (int)(round($payment->amount - $wholeAmount, 2) * 100);
        $geoService = new GeoService;
        $currentDate = date('m/d/Y', $geoService->getUserTimestamp(time()));
        $apt = $payment->apt ?: '';
        $city = $payment->city ? $payment->city . ', ' : '';
        $address2 = $payment->address2 ? $payment->address2 : '';
        $pdf->AddPage();
        $fontName = TCPDF_FONTS::addTTFfont(
            storage_path() . '/fonts/CutiveMono-Regular.ttf',
            'TrueTypeUnicode',
            '',
            96
        );
        $pdf->setFont($fontName, '', 30);
        $pdf->setXY(1420, 130, true);
        $pdf->write(0, $currentDate);
        $pdf->setXY(230, 235, true);
        $pdf->write(0, $payment->payto_fullname);
        $pdf->setXY(1410, 240, true);
        $pdf->write(0, '**$' . number_format($payment->amount, 2));
        $pdf->setXY(105, 300, true);
        $pdf->write(
            0,
            ucfirst($formatter->format($wholeAmount)) . ' dollars and ' . $decimalAmount . '/100********'
        );
        $pdf->setXY(135, 525, true);
        $pdf->write(0, $payment->memo);
        $pdf->setXY(150, 780, true);
        $pdf->write(0, '1790 Swarthmore Ave Unit 8');
        $pdf->setXY(150, 820, true);
        $pdf->write(0, 'Lakewood, NJ 08701');
        $pdf->setXY(1235, 745, true);
        $pdf->write(0, $currentDate);
        $pdf->setXY(1480, 840, true);
        $pdf->write(0, number_format($payment->amount, 2));
        $pdf->setXY(215, 1200, true);
        $pdf->write(0, $payment->payto_fullname);
        $pdf->setXY(215, 1235, true);
        $pdf->write(0, $payment->address);
        if (strlen($apt) > 0 || strlen($address2) > 0) {
            $pdf->setXY(215, 1270, true);
            $pdf->write(0, $apt . (strlen($apt) > 0 && strlen($address2) > 0 ? ', ' : '') . $address2);
            $pdf->setXY(215, 1305, true);
        } else {
            $pdf->setXY(215, 1270, true);
        }
        $pdf->write(0, $city . $payment->state . ' ' . $payment->zip);
        $pdf->setXY(190, 1385, true);
        $pdf->write(0, 'PointsMaker');
        $pdf->setXY(1200, 1485, true);
        $pdf->write(0, $currentDate);
        $pdf->setXY(190, 1520, true);
        $pdf->write(0, $payment->payto_fullname);
        $pdf->setXY(1480, 1380, true);
        $pdf->write(0, number_format($payment->amount, 2));
        $pdf->setXY(1480, 1610, true);
        $pdf->write(0, number_format($payment->amount, 2));
        return $pdf;
    }

    private function getBoxTextStr(Item $item): string
    {
        $boxText = [];
        if ($item->boxType) {
            $boxLength = NumberHelper::removeTrailingZeros($item->boxType->length);
            $boxWidth = NumberHelper::removeTrailingZeros($item->boxType->width);
            $boxHeight = NumberHelper::removeTrailingZeros($item->boxType->height);
            $boxText[] = "BOX:{$item->boxType->name}-{$boxLength}x{$boxWidth}x{$boxHeight}";
        } else {
            $boxText[] = "BOX:N/A";
        }
        if ($item->box_quantity) {
            $boxText[] = "QTY:{$item->box_quantity}";
        }
        if ($item->box_weight) {
            $boxWeight = round(floatval($item->box_weight), 2);
            $boxText[] = "WEIGHT: {$boxWeight}lb";
        }

        return implode(', ', $boxText);
    }
}
