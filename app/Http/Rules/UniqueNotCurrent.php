<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use Illuminate\Support\Facades\DB;
use App\Validators\ErrorList;

/**
 * Class UniqueNotCurrent
 *
 * @package App\Http\Rules
 */
class UniqueNotCurrent implements ValidationCodeRule
{
    private mixed $value;
    private mixed $attribute;
    private mixed $id;
    private mixed $model;
    private string $tableName;
    private string $keyFieldName;
    private string $primaryFieldName;
    private ?string $attributeName ;

    /**
     * Example: 'sku' => ['required', 'string', 'max:40', new UniqueNotCurrent($this->item, 'items')],
     * @param mixed $model
     * @param string $tableName
     * @param string $keyFieldName
     * @param string $primaryFieldName
     */
    public function __construct(
        mixed $model,
        string $tableName,
        string $keyFieldName = 'id',
        string $primaryFieldName = 'id',
        string $attributeName = null
    ) {
        $this->id = $model ? $model->{$keyFieldName} : null;
        $this->model = $model;
        $this->tableName = $tableName;
        $this->keyFieldName = $keyFieldName;
        $this->primaryFieldName = $primaryFieldName;
        $this->attributeName = $attributeName;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $this->value = $value;
        $this->attribute = $attribute;
        $result = DB::table($this->tableName)
            ->where($this->attributeName ?? $attribute, '=', $value)
            ->where($this->primaryFieldName, '!=', $this->model->{$this->keyFieldName})->first();

        return !$result;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return ErrorList::createErrorMessage(
            ErrorList::UNIQUE_INVALID,
            [
                'value' => isset($this->value) ? $this->value : '',
                'attribute' => isset($this->attribute) ? $this->attribute : '',
            ],
            'upc'
        );
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.unique_not_current';
    }
}
