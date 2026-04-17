<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Xls;

use App\Exports\PaymentExport;
use App\Exports\ReceivingExport;
use App\Helpers\ConstantHelper;
use App\Models\Payment\Payment;
use App\Services\Image\ImageService;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Excel;
use App\Exports\PaymentItemsExport;

/**
 * Class XlsService
 * @package App\Services\Xls
 */
class XlsService
{
    private string $filePath = '';

    public function __construct()
    {
        $this->filePath = base_path() . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app'
            . DIRECTORY_SEPARATOR;
    }

    /**
     * @param Payment $payment
     * @return string|null
     */
    public function exportPayment(Payment $payment): ?string
    {
        $fileName = $payment->created_at->format('m-d-Y') . ' ' . Payment::getTypeName($payment->type)
            . (!empty($payment->user->fullName()) ? ' ' . $payment->user->fullName() : '');
        (new PaymentExport($payment))
            ->store($fileName . '.xlsx', 'local', Excel::XLSX);
        return $this->uploadXls($fileName);
    }

    /**
     * @param string $fileName
     * @return string|null
     */
    private function uploadXls(string $fileName = ''): ?string
    {
        $outputFileName = strlen($fileName) > 0 ? $fileName . '.xlsx' : uniqid() . '.xlsx';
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
    public function exportItemsPayment(mixed  $items, string $fileName): ?string
    {
        (new PaymentItemsExport($items))
            ->store($fileName . '.xlsx', 'local', Excel::XLSX);
        return $this->uploadXls($fileName);
    }

    /**
     * @param mixed $receivings
     * @param string $fileName
     * @return string|null
     */
    public function exportReceivings(mixed $receivings, string $fileName): ?string
    {
        (new ReceivingExport($receivings))
            ->store($fileName . '.xlsx', 'local', Excel::XLSX);
        return $this->uploadXls($fileName);
    }
}
