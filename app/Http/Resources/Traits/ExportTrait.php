<?php
namespace App\Http\Resources\Traits;

use App\Exceptions\GeneralException;
use App\Helpers\ConstantHelper;
use App\Services\Image\ImageService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use League\Csv\Writer;
use SplTempFileObject;

trait ExportTrait
{
    /**
     * @param mixed $resource
     * @param string $filename
     * @return string|null
     * @throws GeneralException
     */
    public static function exportCSV(mixed $resource, string $filename = ''): ?string
    {
        try {
            $resourceCollection = new AnonymousResourceCollection($resource, static::class);
            $data = $resourceCollection->toArray(request());
            $csv = Writer::createFromFileObject(new SplTempFileObject());

            $i = 0;
            foreach ($data as $datum) {
                $row = self::assocToFlat($datum);
                if ($i === 0) {
                    $csv->insertOne(array_keys($row));
                }

                $csv->insertOne($row);
                $i++;
            }
            $outputFileName = strlen($filename) > 0 ? $filename . '.csv' : uniqid() . '.csv';
            $outputPath = base_path() . DIRECTORY_SEPARATOR . config('app.imageTemporaryDirectory')
                . DIRECTORY_SEPARATOR . $outputFileName;
            file_put_contents($outputPath, $csv->toString());
            $s3Upload = Storage::disk('s3')
                ->put($outputFileName, file_get_contents($outputPath), ['ACL' => ConstantHelper::ACL_PUBLIC_READ]);
            unlink($outputPath);
            if ($s3Upload) {
                return ImageService::getLink($outputFileName);
            } else {
                return null;
            }
        } catch (Exception $e) {
            throw new GeneralException(__('exceptions.csv.create_error'), $e->getMessage());
        }
    }

    /**
     * @param array $dataRow
     * @param string $prefixKey
     * @return array
     */
    private static function assocToFlat(array $dataRow, string $prefixKey = ''): array
    {
        $return = [];
        foreach ($dataRow as $key => $item) {
            if (!is_array($item)) {
                $return[$prefixKey . $key] = $item;
                continue;
            }

            $return = array_merge($return, self::assocToFlat($item, $prefixKey . $key . '_'));
        }

        return $return;
    }

    /**
     * @param string $entity
     * @param string|null $searchWord
     * @return string
     */
    public static function generateName(string $entity, string $searchWord = null): string
    {
        return Carbon::now()->format('m-d-Y') . ' ' . $entity . $searchWord ? ' ' . $searchWord : '';
    }

    /**
     * @param string $name
     * @return string
     */
    public static function removeRestrictedChars(string $name): string
    {
        return preg_replace("/[^a-zA-Z0-9 -]+/", "", $name);
    }
}
