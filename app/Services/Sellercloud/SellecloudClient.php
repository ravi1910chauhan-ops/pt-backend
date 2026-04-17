<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace App\Services\Sellercloud;

use App\Services\Sellercloud\exceptions\SellercloudException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

/**
 * Class SellecloudClient
 */
class SellecloudClient
{
    public const DEFAULT_PHONE_NUMBER = '+17327847990';
    public const DEFAULT_COUNTRY = 'US';

    /**
     * Get new token before will be expired in 10 minutes
     */
    private const  UPDATE_TOKEN_BEFORE_EXPIRE_IN_MINUTES = 10 * 60;

    /**
     * Api client
     * @var mixed
     */
    public $client;

    /**
     * Api client
     * @var mixed
     */
    public $task;

    /**
     * Api default company Id
     * @var mixed
     */
    public $companyId;

    /**
     * Api default vendor Id
     * @var mixed
     */
    public $vendorId;

    /**
     * Api endpoint
     * @var string
     */
    private $apiUrl;

    /**
     * Api client username
     * @var string
     */
    private $username;

    /**
     * Api client password
     * @var string
     */
    private $password;

    /**
     * Api client token
     * @var string
     */
    private $token;

    /**
     * Api client token expired at
     * @var string
     */
    private $tokenExpiredAt;


    /**
     * SellercloudService constructor.
     * @param array $config
     */
    public function __construct(array $config)
    {
        $this->apiUrl = $config['apiUrl'];
        $this->username = $config['username'];
        $this->password = $config['password'];
        $this->companyId = $config['defaultCompanyId'];
        $this->companyIds = $config['companyIds'];
        $this->vendorId = $config['defaultVendorId'];
    }

    /**
     * SellercloudService destructor.
     * @param array $config
     */
    public function __destruct()
    {
        unset($this->client);
    }

    /**
     * Get SC token
     * @return string|null
     */
    public function getToken(): ?string
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(
            $this->apiUrl . '/token',
            [
                'username' => $this->username,
                'password' => $this->password
            ]
        );

        $data = $response->json();

        if (!$response->successful()) {
            throw new SellercloudException(
                "Unable to get api token. SC response: {$response->status()} {$response->body()}"
            );
        }
        $this->token = (string)Arr::get($data, 'access_token');
        $this->tokenExpiredAt = strtotime(Arr::get($data, '.expires'));

        return $this->token;
    }

    /**
     * Get not expired token or new token
     * @return string|null
     */
    public function getActiveToken(): ?string
    {
        if (empty($this->token) || (!empty($this->token) && !empty($this->tokenExpiredAt) &&
                (time() + self::UPDATE_TOKEN_BEFORE_EXPIRE_IN_MINUTES > $this->tokenExpiredAt))) {
            $this->token = $this->getToken();
        }

        return $this->token;
    }

    /**
     * @param array $params
     * @return Response
     */
    public function createPurchaseOrderRequest(array $params): Response
    {
        return Http::withToken($this->getActiveToken())
            ->post($this->apiUrl . '/PurchaseOrders', $params);
    }

    /**
     * @param string $orderId
     * @param array $params
     * @return Response
     */
    public function getPurchaseOrderRequest(string $orderId, array $params = []): Response
    {
        return Http::withToken($this->getActiveToken())->get($this->apiUrl . '/PurchaseOrders/' . $orderId, $params);
    }

    /**
     * @param string $orderId
     * @param array $params
     * @return Response
     */
    public function createPurchaseOrderItemsRequest(string $orderId, array $params = []): Response
    {
        return Http::withToken($this->getActiveToken())
            ->post($this->apiUrl . '/PurchaseOrders/' . $orderId . '/items', $params);
    }

    /**
     * @param string $orderId
     * @param array $params
     * @return Response
     */
    public function updatePurchaseOrderItemsRequest(string $orderId, array $params = []): Response
    {
        return Http::withToken($this->getActiveToken())
            ->put($this->apiUrl . '/PurchaseOrders/' . $orderId . '/items', $params);
    }

    /**
     * @param string $orderId
     * @param array $params
     * @return Response
     */
    public function createPurchaseOrderReceiveRequest(string $orderId, array $params): Response
    {
        return Http::withToken($this->getActiveToken())
            ->post($this->apiUrl . '/PurchaseOrders/' . $orderId . '/receive', $params);
    }

    /**
     * @param string $orderId
     * @param array $params
     * @return Response
     */
    public function createPurchaseOrderSerialsRequest(string $orderId, array $params = []): Response
    {
        return Http::withToken($this->getActiveToken())
            ->post($this->apiUrl . '/PurchaseOrders/Serials?id=' . $orderId, $params);
    }

    /**
     * @param array $params
     * @return Response
     */
    public function getPurchaseOrderSerialsRequest(array $params = []): Response
    {
        return Http::withToken($this->getActiveToken())->get($this->apiUrl . '/PurchaseOrders/Serials', $params);
    }

    /**
     * @param string $orderId
     * @param array $params
     * @return Response
     */
    public function initDeletePurchaseOrderRequest(string $orderId, array $params = []): Response
    {
        return Http::withToken($this->getActiveToken())->delete($this->apiUrl . '/PurchaseOrders/' . $orderId, $params);
    }

    public function getProductsRequest(array $params): Response
    {
        return Http::withToken($this->getActiveToken())->get($this->apiUrl . '/Catalog', $params);
    }

    /**
     */
    public function createProductRequest(array $data): Response
    {
        return Http::withToken($this->getActiveToken())->post($this->apiUrl . '/Products', $data);
    }

    /**
     */
    public function updateProductRequest(array $data): Response
    {
        return Http::withToken($this->getActiveToken())->put($this->apiUrl . '/Catalog/BasicInfo', $data);
    }

    /**
     */
    public function updateProductAdvancedInfoRequest(array $data): Response
    {
        return Http::withToken($this->getActiveToken())->put($this->apiUrl . '/Catalog/AdvancedInfo', $data);
    }

    public function getProductImagesRequest(array $params): Response
    {
        return Http::withToken($this->getActiveToken())->get($this->apiUrl . '/ProductImage', $params);
    }

    public function createProductImageRequest(array $data): Response
    {
        return Http::withToken($this->getActiveToken())->post($this->apiUrl . '/ProductImage', $data);
    }

    public function deleteProductImageRequest(int $imageID): Response
    {
        return Http::withToken($this->getActiveToken())->delete($this->apiUrl . '/ProductImage/' . $imageID);
    }

    /**
     * @param array $content
     * @return void
     */
    public function getOrdersRequest(array $params): Response
    {
        return Http::withToken($this->getActiveToken())->get($this->apiUrl . '/Orders', $params);
    }

    public function getOrderNotesRequest(array $params): Response
    {
        return Http::withToken($this->getActiveToken())->get($this->apiUrl . '/Orders/Notes', $params);
    }

    public function getOrdersSerialsRequest(array $params = []): Response
    {
        return Http::withToken($this->getActiveToken())->get($this->apiUrl . '/Orders/Serials', $params);
    }

    public function getWarehousesRequest(array $params = []): Response
    {
        return Http::withToken($this->getActiveToken())->get($this->apiUrl . '/Warehouses', $params);
    }
}
