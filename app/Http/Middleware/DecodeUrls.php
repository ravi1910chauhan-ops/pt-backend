<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TransformsRequest;

class DecodeUrls extends TransformsRequest
{
    /**
     * The attribute names that should be decoded.
     *
     * @var array
     */
    protected array $transform = [
        'search',
    ];

    /**
     * @param $key
     * @param $value
     * @return mixed|string
     */
    protected function transform($key, $value): mixed
    {
        if (in_array($key, $this->transform, true)) {
            return urldecode($value);
        }

        return $value;
    }
}
