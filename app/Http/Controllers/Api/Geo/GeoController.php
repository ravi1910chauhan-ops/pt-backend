<?php

namespace App\Http\Controllers\Api\Geo;

use App\Http\Controllers\Controller;
use App\Services\Geo\GeoService;

class GeoController extends Controller
{
    /**
     * @param GeoService $geo
     * @return array
     */
    public function states(GeoService $geo): array
    {
        return $geo->getStatesList();
    }
    
    /**
     * @param GeoService $geo
     * @return array
     */
    public function countries(GeoService $geo): array
    {
        return $geo->getCountriesList();
    }
}
