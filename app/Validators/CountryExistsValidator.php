<?php

namespace App\Validators;

use App\Services\Geo\GeoService;

trait CountryExistsValidator
{

    /**
     * Validate that an attribute exists.
     *
     * @param mixed $value
     *
     * @return bool
     */
    public function validateCountryExists($attribute, $value, $parameters): bool //NOSONAR
    {
        $data = data_get((new GeoService)->getCountriesList(), '*.id');

        return in_array($value, $data);
    }
}
