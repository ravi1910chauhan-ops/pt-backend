<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Parser;

use League\Csv\Reader;
use Illuminate\Support\Arr;
use App\Services\Parser\BaseParser;
use Illuminate\Support\Facades\DB;

/**
 * Class SellercloudService
 * @SuppressWarnings(PHPMD)
 */
class DataParserService
{
    private $fieldsIndexes = [];
    private $notMappedFieldsIndexes = [];
    private $allSourceFieldsIndexes = [];
    private $tablesInfo = [];
    private $config;
    private $records;
    private $totalRecords = 0;
    private $imported = 0;
    private $ignored = 0;
    
    public $errors = [];
    public $showProcess = false;
    

    
    /**
     * @param array $columns
     * @return void
     */
    public function getColumnIndexes(array $columns): void
    {
        foreach ($this->config['tables'] as $tableName => $table) {
            $fields = Arr::get($table, 'fieldsMap');
            foreach ($fields as $fieldName => $mappedField) {
                $index = 0;
                foreach ($columns as $column) {
                    if ($mappedField == $column) {
                        $this->fieldsIndexes[$tableName][$fieldName] = $index;
                    }
                    $index++;
                }
            }
            $fields = Arr::get($table, 'fieldsNotMap');
            if (is_countable($fields)) {
                foreach ($fields as $fieldName => $notMappedField) {
                    $index = 0;
                    foreach ($columns as $column) {
                        if ($notMappedField == $column) {
                            $this->notMappedFieldsIndexes[$tableName][$fieldName] = $index;
                        }
                        $index++;
                    }
                }
            }
            foreach ($columns as $index => $column) {
                $this->allSourceFieldsIndexes[trim(strtolower($column))] = $index;
            }
        }
    }
    
    /**
     * @return void
     */
    public function getTablesInfo(): void
    {
        foreach ($this->config['tables'] as $tableName => $table) {
            $this->tablesInfo[$tableName]['modelClass'] = Arr::get($table, 'modelClass');
            $this->tablesInfo[$tableName]['uniqueField'] = Arr::get($table, 'uniqueField');
            $this->tablesInfo[$tableName]['ignore'] = Arr::get($table, 'ignore');
        }
    }
    
    /**
     * @param string $tableName
     * @param string $fieldName
     * @param string|null $value
     * @return mixed|null
     */
    public function applyFilter(string $tableName, string $fieldName, ?string $value): mixed
    {
        $fieldsFilters = Arr::get($this->config['tables'][$tableName], 'fieldsFilters.'.$fieldName);
        if (!empty($fieldsFilters) && $value !== null) {
            foreach ($fieldsFilters as $filterName) {
                $filter = new BaseParser;
                $value = $filter->{$filterName}($value);
            }
        }
        return $value;
    }
    
    /**
     * @param string $tableName
     * @param mixed $model
     * @param array $data
     * @param mixed $value
     * @return void
     */
    public function applyCallable(string $tableName, mixed $model, array $data, mixed $value): void
    {
        $fieldsCallable = Arr::get($this->config['tables'][$tableName], 'fieldsMapCallable');
        if (!empty($fieldsCallable) && $value !== null) {
            foreach ($fieldsCallable as $callable) {
                $fieldName = Arr::get($callable, 'fieldName');
                $fieldValueFrom = Arr::get($callable, 'fieldValueFrom');
                $filterType = Arr::get($callable, 'filterType');
                $callable = Arr::get($callable, 'callable');
                if (is_callable($callable)) {
                    $fieldIndex = isset($this->allSourceFieldsIndexes[$fieldValueFrom]) ?
                        $this->allSourceFieldsIndexes[$fieldValueFrom] : null;
                    if ($fieldIndex !== null) {
                        $fieldValueFrom = $data[$fieldIndex];
                        if ($filterType == 'void') {
                            $callable($fieldName, $fieldValueFrom, $model);
                        }
                        if ($filterType == 'assign') {
                            $model->{$fieldName} = $callable($fieldName, $fieldValueFrom, $model);
                        }
                    }
                }
            }
        }
    }
    
    /**
     * @param string $tableName
     * @param string $fieldName
     * @param string|null $value
     * @return string
     */
    public function applyMappedFieldValue(string $tableName, string $fieldName, ?string $value): ?string
    {
        $fieldsValueMap = Arr::get($this->config['tables'][$tableName], 'fieldsValueMap.'.$fieldName);
        if ($fieldsValueMap) {
            $fieldValue = isset($fieldsValueMap[$value]) ? $fieldsValueMap[$value] : $value;
            if ($fieldValue !== null) {
                return (string)$fieldValue;
            }
        }
        return $value !== null ? (string)$value : null;
    }
    
    /**
     * @param mixed $model
     * @param string $tableName
     * @param array $data
     * @return void
     */
    public function applyDefaultFilters(mixed $model, string $tableName, array $data): void
    {
        $fieldsFilters = Arr::get($this->config['tables'][$tableName], 'fieldsAssignDefaultFilters');
        if (!empty($fieldsFilters)) {
            foreach ($fieldsFilters as $fieldName => $filters) {
                foreach ($filters as $filter) {
                    $filterName = Arr::get($filter, 'filterName');
                    $filterType = Arr::get($filter, 'filterType');
                    $filter = new BaseParser;
                    if ($filterType == 'void') {
                        $filter->{$filterName}(null, $model, $data);
                    }
                    if ($filterType == 'assign') {
                        $model->{$fieldName} = $filter->{$filterName}(null, $model, $data);
                    }
                }
            }
        }
    }
    
    /**
     * @param array $models
     * @param mixed $model
     * @return void
     */
    public function applyRelationFields(array $models, mixed $model): void
    {
        $modelsRelations = Arr::get($this->config, 'modelsRelations');
        if (!empty($modelsRelations)) {
            foreach ($modelsRelations as $relationChildModel => $relation) {
                $childModel = $parentModel = null;
                $relationParentModel = Arr::get($relation, 'relation');
                $relationField = Arr::get($relation, 'relationField');
                $primaryField = Arr::get($relation, 'primaryField');
                if (!empty($relationParentModel) && !empty($relationField)) {
                    foreach ($models as $model) {
                        if ($model instanceof $relationParentModel) {
                            $parentModel = $model;
                        }
                        if ($model instanceof $relationChildModel) {
                            $childModel = $model;
                        }
                    }
                    if ($parentModel && $childModel) {
                        $childModel->{$relationField} = $parentModel->{$primaryField};
                    }
                }
            }
        }
    }
    
    /**
     * @param string $tableName
     * @param mixed $model
     * @param array $data
     * @return void
     */
    public function assignFields(string $tableName, mixed $model, array $data): void
    {
        foreach ($this->fieldsIndexes[$tableName] as $fieldName => $fieldIndex) {
            $model->{$fieldName} = $this->applyFilter(
                $tableName,
                $fieldName,
                $this->applyMappedFieldValue($tableName, $fieldName, $data[$fieldIndex])
            );
            $this->applyCallable(
                $tableName,
                $model,
                $data,
                $this->applyFilter(
                    $tableName,
                    $fieldName,
                    $this->applyMappedFieldValue($tableName, $fieldName, $data[$fieldIndex])
                )
            );
        }
        $this->applyDefaultFilters($model, $tableName, $data);
    }
    
    /**
     * @param array $models
     * @param mixed $model
     * @return void
     */
    public function applyRelationFieldsFilters(array $models, mixed $model, array $data): void
    {
        $modelsRelations = Arr::get($this->config, 'modelsRelationsFilters');
        if (!empty($modelsRelations)) {
            foreach ($modelsRelations as $relation) {
                $modelClass = Arr::get($relation, 'modelClass');
                $childModel = null;
                foreach ($models as $model) {
                    if ($model instanceof $modelClass) {
                        $childModel = $model;
                    }
                }
                $filterName = Arr::get($relation, 'filterName');
                $filterType = Arr::get($relation, 'filterType');
                $filterFieldNotMapped = Arr::get($relation, 'filterFieldNotMapped');
                $tableName = Arr::get($relation, 'tableName');
                $dataIndex = Arr::get($this->notMappedFieldsIndexes, $tableName.'.'.$filterFieldNotMapped);
                $filter = new BaseParser($this);
                $params = [
                    'models' => $models,
                    'model' => $model,
                    'data' => $data,
                    'dataIndex' => $dataIndex,
                    'relation' => $relation,
                ];
                if ($filterType == 'void') {
                    $filter->{$filterName}(null, $params);
                }
                if ($filterType == 'assign') {
                    $model->{$fieldName} = $filter->{$filterName}(null, $params);
                }
            }
        }
    }
    
    /**
     * @param array $models
     * @param int $recordIndex
     * @param array $data
     * @param mixed $uniqueModel
     * @param string $uniqueField
     * @return bool
     */
    public function saveRecord(
        array $models,
        int $recordIndex,
        array $data,
        mixed $uniqueModel,
        string $uniqueField,
        bool $updateRecord
    ): bool {
        $totalModels = 0;
        
        DB::beginTransaction();
        foreach ($models as $model) {
            try {
                if (!$uniqueModel) {
                    DB::rollBack();
                    
                    return false;
                }
                if ($model instanceof $uniqueModel) {
                    $exists = $uniqueModel::where($uniqueField, $model->{$uniqueField})->first();
                    if ($exists && !$updateRecord) {
                        $this->ignored++;
                        DB::rollBack();
                        
                        return false;
                    }
                    if ($exists && $updateRecord) {
                        $attributes = $model->attributesToArray();
                        $exists->fill($attributes);
                        $model = $exists;
                    }
                }

                $ignoreRecord = false;
                $ifField = $fieldName = $fieldValue = 0;
                $ignore = Arr::get($this->tablesInfo, $model->getTable().'.ignore');
                if ($ignore) {
                    $ifField = Arr::get($ignore, 'ifField');
                    if ($ifField) {
                        foreach ($ifField as $key => $value) {
                            $fieldName = $key;
                            $fieldValue = $value;
                            break;
                        }
                    }
                    if ($fieldName !== null && $fieldValue !== null &&
                        $model->{$fieldName} == $fieldValue) {
                        $ignoreRecord = true;
                    }
                }

                if (!$ignoreRecord && $model->save()) {
                    $totalModels++;
                }
                $this->applyRelationFieldsFilters($models, $model, $data);
                $this->applyRelationFields($models, $model);
            } catch (\Exception $ex) {
                $this->errors[] = [
                    'index' => $recordIndex,
                    'data' => implode(';', $data),
                    'error' => $ex->getMessage(),
                ];
            }
        }
        
        if ($totalModels == count($models)) {
            DB::commit();
            
            return true;
        }
        DB::rollBack();
        
        return false;
    }
    
    /**
     * @param string $inputFile
     * @param string $configFile
     * @return array
     */
    public function parse(string $inputFile, string $configFile): array
    {
        $result = [];
        if (is_readable($inputFile) && is_readable($configFile)) {
            $this->config = include($configFile);
            $reader = Reader::createFromPath($inputFile);
            $columns = array_map('trim', array_map('strtolower', $reader->fetchOne()));
            
            $this->getColumnIndexes($columns);
            $this->getTablesInfo();

            $this->records = $reader->setHeaderOffset(0)->getRecords();
            $this->totalRecords = count(iterator_to_array($this->records));
            $processed = 0;
            $chunk = ceil($this->totalRecords/100);
            $newChunk = 0;
            foreach ($this->records as $recordIndex => $record) {
                $processed++;
                $values = array_values($record);
                
                $models = [];
                $uniqueModel = $uniqueFieldName = null;
                $updateRecord = Arr::get($this->config, 'updateRecord', false);
                foreach ($this->tablesInfo as $tableName => $tableInfo) {
                    $modelClass = Arr::get($tableInfo, 'modelClass');
                    $uniqueField = Arr::get($tableInfo, 'uniqueField');
                    if (!empty($uniqueField) && empty($uniqueFieldName)) {
                        $uniqueFieldName = $uniqueField;
                    }
                    $model = new $modelClass;
                    $this->assignFields($tableName, $model, $values);
                    $models[] = $model;
                    if (!empty($uniqueField)) {
                        $uniqueModel = $model;
                    }
                }
                if ($this->saveRecord($models, $recordIndex, $values, $uniqueModel, $uniqueFieldName, $updateRecord)) {
                    $this->imported++;
                }
                if ($this->showProcess && $processed > $chunk) {
                    $newChunk++;
                    $processed = 0;
                    echo $newChunk . '% ';
                }
            }
        }
        
        $result['total'] = $this->totalRecords;
        $result['imported'] = $this->imported;
        $result['ignored'] = $this->ignored;
        $result['errors'] = $this->errors;
        
        return $result;
    }
}
