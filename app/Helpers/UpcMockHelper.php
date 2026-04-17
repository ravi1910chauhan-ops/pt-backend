<?php

namespace App\Helpers;

use Faker\Factory;

class UpcMockHelper
{
    /**
     * @param $upc
     * @param $title
     * @param $model
     * @param $brand
     * @return string
     */
    public static function mockJson($upc = null, $title = null, $model = null, $brand = null): string
    {
        return json_encode(self::prepareArray($upc, $title, $model, $brand));
    }

    /**
     * @param $upc
     * @param $title
     * @param $model
     * @param $brand
     * @return array
     */
    private static function prepareArray($upc, $title, $model, $brand): array
    {
        $faker = Factory::create();
        return [
            "code" => "OK",
            "total" => 1,
            "offset" => 0,
            "items" => [
                [
                    "ean" => $upc ?? (string)mt_rand(100000000000, 999999999999),
                    "title" => $title ?? $faker->text(20),
                    "description" => $faker->text(100),
                    "upc" => $upc ?? (string)mt_rand(100000000000, 999999999999),
                    "brand" => $brand ?? $faker->text(20),
                    "model" => $model ?? $faker->text(20),
                    "color" => "Gold",
                    "size" => "",
                    "dimension" => "",
                    "weight" => "3.7 lb",
                    "category" => "Electronics > Audio > Audio Components > Headphones & Headsets",
                    "currency" => "CAD",
                    "lowest_recorded_price" => 1,
                    "highest_recorded_price" => 14499.99,
                    "images" => [],
                    "offers" => [
                        [
                            "merchant" => "Newegg Canada",
                            "domain" => "Newegg Canada",
                            "title" => $title ?? $faker->text(20),
                            "currency" => "CAD",
                            "list_price" => "",
                            "price" => 313.98,
                            "shipping" => "Free Shipping",
                            "condition" => "New",
                            "availability" => "Out of Stock",
                            "updated_t" => 1610675614
                        ]
                    ],
                    "elid" => "224703067079"
                ]
            ]
        ];
    }
}
