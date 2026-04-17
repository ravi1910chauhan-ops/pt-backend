<?php

namespace App\Services\Deal;

use App\Http\Resources\Api\Csv\Deal\DealCsvResource;
use App\Models\Deal\Deal;
use Illuminate\Support\Facades\Storage;

class DealExportService
{
    public function handle(array $filters): array
    {
        $fileName = 'deals_export_' . now()->format('Ymd_His') . '.csv';
        $filePath = 'exports/' . $fileName;
        $handle = fopen(storage_path('app/' . $filePath), 'w');

        // Header row
        fputcsv($handle, [
            'Deal ID', 'Title', 'Cost', 'Commission', 'Total', 'Stores', 'Items', 'Commitment',
            'Location', 'Notes', 'Flags', 'Start Date', 'End Date', 'Active', 'On Sale', 'In Store',
        ]);

        Deal::with(['stores', 'items', 'notes', 'flags'])
            ->filter($filters)
            ->chunk(500, function ($deals) use ($handle) {
                foreach ($deals as $deal) {
                    $resource = new DealCsvResource($deal);
                    fputcsv($handle, array_values($resource->toArray(request())));
                }
            });

        fclose($handle);

        return [
            'url' => Storage::url($filePath), // Example: /storage/exports/deals_export_20250623.csv
        ];
    }
}
