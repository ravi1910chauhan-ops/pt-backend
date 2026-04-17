<?php

namespace App\DataTransfer;

use App\DataTransfer\Contracts\DataInterface;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Class DataAdapter
 *
 * @package App\DataTransfer
 */
class DataAdapter
{
    public function transfer(DataInterface $template)
    {
        $data = [];

        try {
            $inputFileType = IOFactory::identify($template->filePath);
            $reader = IOFactory::createReader($inputFileType);
            /** @var Spreadsheet $spreadsheet */
            $spreadsheet = $reader->load($template->filePath);
            $worksheets = $spreadsheet->getAllSheets();

            /** @var Worksheet $worksheet */
            foreach ($worksheets as $worksheet) {
                $test = $worksheet->toArray();
                $first = array_shift($test);
                foreach ($test as $rowData) {
                    $flip = array_flip($template->getTemplate());
                    $keys = array_keys(array_flip($first));
                    $values = array_values($rowData);
                    $unionRows = array_combine($keys, $values);
                    $arrayIntersect = array_intersect_key($unionRows, $flip);
                    $replace = array_replace_recursive($flip, $arrayIntersect);
                    $resultKeys = array_values($flip);
                    $resultValues = array_values($replace);
                    $data[] = array_merge($template->getAdditionFields(), array_combine($resultKeys, $resultValues));
                }
            }

            $this->insert($data, $template->table);
        } catch (\Throwable $e) {
            echo $e->getMessage();
        }
    }

    /**
     * @return array
     */
    protected function getAdditionFields(): array
    {
        return [];
    }


    /**
     * @param array $data
     * @param string $tableName
     */
    protected function insert(array $data, string $tableName)
    {
        DB::transaction(function () use ($data, $tableName) {
            $chunk = array_chunk($data, 500);

            foreach ($chunk as $item) {
                DB::table($tableName)->insert($item);
            }
        });
    }
}
