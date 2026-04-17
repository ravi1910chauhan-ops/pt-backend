<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Item;

use App\Exceptions\MessagesList;
use App\Helpers\UpcMockHelper;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Mockery;
use Psr\Http\Message\ResponseInterface;

/**
 * Class CheckUpcService
 *
 * @package App\Services\Item
 */
class CheckUpcService
{
    /**
     * @var ClientInterface
     */
    protected $client;

    /**
     * UPCItemDBManager constructor.
     */
    public function __construct(Client $client)
    {
        if (Config('app.env') === 'testing') {
            $mock = Mockery::mock(Client::class);

            $mock->shouldReceive('request')->andReturn(new Response(200, [], UpcMockHelper::mockJson()));
            $this->client = $mock;
        } else {
            $this->client = $client;
        }
    }

    public static function getUrl()
    {
        return config('upcitemdb.url');
    }

    /**
     * @return array
     */
    protected function getHeaders(): array
    {
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        $keyType = config('upcitemdb.key_type');

        if (!empty($keyType)) {
            $headers['key_type'] = $keyType;
        }

        $userKey = config('upcitemdb.user_key');

        if (!empty($userKey)) {
            $headers['user_key'] = $userKey;
        }

        return $headers;
    }

    /**
     * @param $upc
     * @return array
     * @throws GuzzleException
     */
    public function lookup($upc): array
    {
        try {
            $response = $this->request($upc);
            $body = $response->getBody();
            $content = $body->getContents();
            if ($response->getStatusCode() != 200) {
                abort(404, MessagesList::UPCITEMDB_NOT_FOUND);
            }
            $items = json_decode($content, true);
            $item = $items['items'][0];
            $floatWeight = floatval(Arr::get($item, 'weight'));
            return [
                'upc' => $upc,
                'title' => Arr::get($item, 'title'),
                'description' => Arr::get($item, 'description'),
                'brand' => Arr::get($item, 'brand'),
                'model' => Arr::get($item, 'model'),
                'color' => Arr::get($item, 'color'),
                'size' => Arr::get($item, 'size'),
                'dimensions' => Arr::get($item, 'dimensions'),
                'weight' => $floatWeight > 0 ? $floatWeight : null,
                'category' => Arr::get($item, 'category'),
                'elid' => Arr::get($item, 'elid'),
                'asin' => Arr::get($item, 'asin'),
                'imageUrl' => Arr::get($item, 'images') ? array_slice(Arr::get($item, 'images'), 0, 3) : null
            ];
        } catch (Exception $exception) {
            DB::table('logs')->insert(['object' => 'upcitemdb','log' => $exception]);
            abort(404, MessagesList::UPCITEMDB_NOT_FOUND);
        }
    }

    /**
     * @param string|null $upc
     * @return string|null
     */
    public static function getUpcUrl(?string $upc): ?string
    {
        if (!$upc) {
            return null;
        }

        return config('upcitemdb.lookup_url') . $upc;
    }

    /**
     * @param string|null $upc
     * @return ResponseInterface
     * @throws GuzzleException
     */
    private function request(?string $upc): ResponseInterface
    {
        $headers = $this->getHeaders();
        return $this->client->request(
            'GET',
            'lookup',
            [
                'headers' => $headers,
                'query' => ['upc' => $upc],
            ]
        );
    }
}
