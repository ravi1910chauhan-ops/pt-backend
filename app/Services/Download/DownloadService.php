<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Download;

use Illuminate\Support\Arr;

class DownloadService
{
    
    /**
     * @param array $data
     * @return mixed
     */
    public function downloadFile(array $data): mixed
    {

        $url = Arr::get($data, 'url');
        $fileName = basename($url);
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        
        $contentType = match ($extension) {
            'pdf' => 'application/pdf',
            'csv' => 'text/csv',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'xls' => 'application/vnd.ms-excel',
            default => null,
        };
        
        if (!$contentType) {
            return null;
        }

        header("Content-Type: $contentType");
        header("Content-Disposition: attachment; filename=$fileName");
        header("Content-Transfer-Encoding: binary");
        header("Access-Control-Allow-Origin: *");

        echo file_get_contents(str_replace(' ', '%20', $url));
    }
}
