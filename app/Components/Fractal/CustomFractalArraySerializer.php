<?php

declare(strict_types=1);

namespace App\Components\Fractal;

use League\Fractal\Serializer\ArraySerializer;

/**
 * Class CustomFractalArraySerializer
 * @package App\Components\Fractal
 */
class CustomFractalArraySerializer extends ArraySerializer
{
    /**
     * @param string $resourceKey
     * @param array $data
     * @return array
     */
    public function collection($resourceKey, array $data): array
    {
        if ($resourceKey) {
            return [$resourceKey => $data];
        }

        return $data;
    }
}
