<?php

namespace App\Components\Fractal;

use League\Fractal\Serializer\ArraySerializer;

/**
 * Class SimpleArraySerializer
 * @package App\Components\Fractal
 */
class SimpleArraySerializer extends ArraySerializer
{
    /**
     * Serialize a collection.
     *
     * @param string $resourceKey
     * @param array  $data
     *
     * @return array
     */
    public function collection($resourceKey, array $data): array
    {
        return [$resourceKey ?: $data];
    }
}
