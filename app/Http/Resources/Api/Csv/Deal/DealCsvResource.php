<?php
namespace App\Http\Resources\Api\Csv\Deal;

use App\Http\Resources\Traits\ExportTrait;
use App\Models\Deal\Deal;
use App\Services\Geo\GeoService;
use App\Services\Image\ImageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;

class DealCsvResource extends JsonResource
{
    use ExportTrait;

    /**
     * Convert deal resource to array for CSV.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        /** @var Deal $this */
        $geoService = new GeoService();

        $boxDimensions = $this->boxType ?
            $this->boxType->length.' - '.$this->boxType->width.' - '. $this->boxType->height : '';
        
        // Flatten and sanitize stores (from dealItems)
        $storeTitles = [];
        foreach ($this->dealItems as $index => $dealItem) {
            
            
            if ($dealItem->stores) {
                // If stores is already an array (decoded in controller)
                if (is_array($dealItem->stores)) {
                    Log::info("Processing stores as array");
                    foreach ($dealItem->stores as $storeIndex => $store) {
                        Log::info("Store {$storeIndex}:", $store);
                        if (isset($store['title']) && !empty($store['title'])) {
                            $storeTitles[] = $store['title'];
                        }
                    }
                }
                // If stores is still a JSON string
                elseif (is_string($dealItem->stores)) {
                    Log::info("Processing stores as JSON string");
                    $stores = json_decode($dealItem->stores, true);
                    Log::info("Decoded stores:", ['stores' => $stores, 'json_error' => json_last_error()]);
                    if (is_array($stores)) {
                        foreach ($stores as $storeIndex => $store) {
                            Log::info("Store {$storeIndex}:", $store);
                            if (isset($store['title']) && !empty($store['title'])) {
                                $storeTitles[] = $store['title'];
                            }
                        }
                    }
                }
            }
        }
        $storeTitles = array_unique(array_filter($storeTitles));
        Log::info('Final store titles:', $storeTitles);

        // Flatten and sanitize items (from dealItems)
        $itemTitles = collect($this->dealItems)
            ->map(function ($dealItem) {
                $title = $dealItem->title ?? '';
            
                
                // Build item string with available data
                $itemParts = array_filter([$title]);
                               
                return implode(' (', $itemParts) . str_repeat(')', count($itemParts) - 1);
            })
            ->filter()
            ->toArray();

        
        // Commitment details (per deal item)
        $commitmentDetails = [];

        foreach ($this->dealItems as $dealItem) {
            if (!empty($dealItem->commitmentItems)) {
                foreach ($dealItem->commitmentItems as $commit) {
                    $commitmentDetails[] = sprintf(
                        'ItemID: %s, Commit_Qty: %s, UserID: %s (%s %s)',
                        $commit->deal_item_id,
                        $commit->commit_qty,
                        $commit->user_id,
                        $commit->first_name ?? '',
                        $commit->last_name ?? ''
                    );
                }
            }
        }

        // Location
        $locationText = collect(json_decode($this->location, true))
            ->pluck('label')
            ->filter()
            ->implode('| ');

        // Note
        $noteTitles = collect(json_decode($this->notes, true))
            ->pluck('note_title')
            ->filter()
            ->implode(', ');

        //  Flags
        $flagTitles = collect(json_decode($this->flags, true))
            ->pluck('flag_title')
            ->filter()
            ->implode(', ');

        return [
            'Deal ID'     => $this->deal_id,
            'Title'       => $this->title,
            'Cost'        => (double)$this->cost,
            'Commission'  => (double)$this->commission,
            'Total'       => (double)$this->total,
            'Stores'      => implode(', ', $storeTitles),
            'Items'       => implode(' | ', $itemTitles),
            'Commitments'     => implode(' | ', $commitmentDetails),
            'Location'    => $locationText,
            'Notes'       => $noteTitles,
            'Flags'       => $flagTitles,
           'Start Date'  => $this->start_date,
            'End Date'    => $this->end_date,
            'Active'      => $this->active ? 'Yes' : 'No',
            'On Sale'     => $this->on_sale ? 'Yes' : 'No',
            'In Store'    => $this->in_store ? 'Yes' : 'No',
        ];
    }
}