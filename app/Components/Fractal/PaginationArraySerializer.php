<?php

namespace App\Components\Fractal;

use League\Fractal\Pagination\PaginatorInterface;
use League\Fractal\Serializer\ArraySerializer;

/**
 * Class PaginationArraySerializer
 *
 * @package App\Components\Fractal
 */
class PaginationArraySerializer extends ArraySerializer
{
    /**
     * @param string $resourceKey
     * @param array  $data
     *
     * @return array
     */
    public function collection($resourceKey, array $data): array
    {
        return $resourceKey ? [$resourceKey => $data] : $data;
    }

    /**
     * @param array $meta
     *
     * @return array
     */
    public function meta(array $meta): array
    {
        if (empty($meta)) {
            return [];
        }

        return $meta;
    }

    /**
     * @param PaginatorInterface $paginator
     *
     * @return array
     */
    public function paginator(PaginatorInterface $paginator): array
    {
        return [
            'meta' => [
                'count' => (int) $paginator->getTotal(),
                'page' => (int) $paginator->getCurrentPage(),
                'perPage' => (int) $paginator->getPerPage(),
            ],
        ];
    }
}
