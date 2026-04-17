<?php

namespace App\Validators;

use App\Services\Geo\GeoService;

trait StateExistsValidator
{
    /**
     * Validate that an attribute exists.
     *
     * @param mixed $value
     *
     * @return bool
     */
    public function validateStateExists($attribute, $value, $parameters): bool //NOSONAR
    {
        $data = data_get((new GeoService)->getStatesList(), '*.id');

        return in_array($value, $data);
    }
}
