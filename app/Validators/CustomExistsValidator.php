<?php

namespace App\Validators;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

trait CustomExistsValidator
{

    /**
     * Validate that an attribute exists in DB table.
     *
     * @param mixed $value
     * @param array $parameters
     *
     * @return Model|Builder|object
     */
    public function validateCustomExists($value, array $parameters)
    {
        $tableName = $parameters[0];
        $fieldName = $parameters[1];

        return DB::table($tableName)->where($fieldName, $value)->first();
    }
}
