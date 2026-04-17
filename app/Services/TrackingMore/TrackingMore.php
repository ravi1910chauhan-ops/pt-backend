<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\TrackingMore;

use App\Models\Courier\Courier;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use App\Models\TrackingNumber\TrackingNumber;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Arr;

class TrackingMore
{
    /**
     *  Array of current checked tracking number in Trackingmore
     * @var array
     */
    public $trackingNumbersData = [];
    
    public $reloadCouriers = false;

    /**
     * Api endpoint
     * @var string
     */
    private $apiUrl;

    /**
     * Api key
     * @var string
     */
    private $key;
    /**
     * Api client
     * @var mixed
     */
    private $client;

    public const NOT_FOUND_STATUS = 'notfound';
    public const DELIVERED_STATUS = 'delivered';

    public const USPS_TN_LENGTH = 22;
    public const WALMART_TN_LENGTH = 15;

    /**
       TrackingMore constructor.
     * @param array $config
     */
    public function __construct(array $config)
    {
        $this->apiUrl = $config['apiUrl'];
        $this->key = $config['key'];
        $this->client = curl_init();
        curl_setopt($this->client, CURLOPT_RETURNTRANSFER, true);
        $headers = [
           'Tracking-Api-Key:' . $this->key,
           'Content-Type: application/json',
        ];
        curl_setopt($this->client, CURLOPT_HTTPHEADER, $headers);
    }

    /**
       TrackingMore destructor.
     * @param array $config
     */
    public function __destruct()
    {
        if (!empty($this->client)) {
            curl_close($this->client);
        }
    }

    /**
     * @param array $trackingNumbers
     * @return array
     */
    public function getTrackingNumbersData(array $trackingNumbers): array
    {
        $response = null;
        foreach ($trackingNumbers as $trackingNumber) {
            curl_setopt(
                $this->client,
                CURLOPT_URL,
                $this->apiUrl . '/couriers/detect'
            );
            $data = json_encode(['tracking_number' => $trackingNumber]);
            curl_setopt($this->client, CURLOPT_POSTFIELDS, $data);
            $trackingMoreResponse = curl_exec($this->client);
            $response[] = [
                'trackingNumber' => $trackingNumber,
                'data' => $trackingMoreResponse ? json_decode($trackingMoreResponse, true)['data'] : null
            ];
        }
        return $response ?? [];
    }

    /**
     * @param array $trackingNumbers
     * @return array
     */
    public function getNotFoundTrackingNumbers(array $trackingNumbers): array
    {
        $foundTrackingNumbers = $notFoundTrackingNumbers = [];
        $this->trackingNumbersData = $this->getTrackingNumbersData($trackingNumbers);

        foreach ($this->trackingNumbersData as $item) {
            if ($item['data']) {
                $foundTrackingNumbers[] = $item['trackingNumber'];
            }
        }
        foreach ($trackingNumbers as $trackingNumber) {
            if (array_search($trackingNumber, $foundTrackingNumbers) === false) {
                $notFoundTrackingNumbers[] = $trackingNumber;
            }
        }
        return $notFoundTrackingNumbers;
    }

    /**
     * @return void
     */
    public function loadCouriersData(): void
    {
        if ($this->reloadCouriers) {
            curl_setopt($this->client, CURLOPT_URL, $this->apiUrl.'/couriers/all');
            curl_setopt($this->client, CURLOPT_POST, false);
            $response = json_decode(curl_exec($this->client), true);
            if (isset($response['data'])) {
                foreach ($response['data'] as $courier) {
                    if (isset($courier['courier_code']) && isset($courier['courier_logo'])) {
                        $model = Courier::query()->where('name', '=', strtolower($courier['courier_code']))->first();
                        if (!$model) {
                            $model = new Courier;
                            $model->name = $courier['courier_code'];
                            $model->url = str_replace('//s.', 'https://s.', $courier['courier_logo']);
                            $model->save();
                        }
                    }
                }
            }
        }
    }

    /**
     * @param string $trackingNumber
     * @return array|null
     */
    public function getCourier(string $trackingNumber): ?array
    {
        $couriers = [];
        foreach ($this->trackingNumbersData as $item) {
            if (isset($item['data']) && $trackingNumber === $item['trackingNumber']) {
                foreach ($item['data'] as $courier) {
                    $couriers[] = $courier['courier_code'];
                }
            }
        }

        if (strlen($trackingNumber) === self::WALMART_TN_LENGTH && str_starts_with($trackingNumber, '2000')) {
            return Courier::query()->where('name', 'walmart')->get()->pluck('id')->toArray();
        }

        if (strlen($trackingNumber) === self::USPS_TN_LENGTH && is_numeric($trackingNumber)) {
            return Courier::query()->where('name', 'usps')->get()->pluck('id')->toArray();
        }

        if (!empty($couriers)) {
            return Courier::query()->whereIn('name', $couriers)->get()->pluck('id')->toArray();
        }
        return null;
    }

    /**
     * @param string $trackingNumber
     * @param string $courier
     * @return bool
     */
    private function createTracking(string $trackingNumber, string $courier): bool
    {
        curl_setopt(
            $this->client,
            CURLOPT_URL,
            $this->apiUrl . '/trackings/create'
        );
        $data = json_encode(['tracking_number' => $trackingNumber, 'courier_code' => $courier]);
        curl_setopt($this->client, CURLOPT_POSTFIELDS, $data);
        $trackingMoreResponse = json_decode(curl_exec($this->client), true);

        if (isset($trackingMoreResponse['data'])
            && isset($trackingMoreResponse['data']['tracking_jumber'])) {
            return true;
        }

        return false;
    }

    /**
     * @param string $trackingNumber
     * @return array|null
     */
    private function getTrackingNumberDetails(string $trackingNumber): ?array
    {
        curl_setopt(
            $this->client,
            CURLOPT_URL,
            $this->apiUrl . '/trackings/get?tracking_numbers=' . $trackingNumber
        );
        curl_setopt($this->client, CURLOPT_POST, false);
        $trackingMoreResponse = json_decode(curl_exec($this->client), true);

        if (isset($trackingMoreResponse['data'])) {
            foreach ($trackingMoreResponse['data'] as $tracking) {
                if (strcmp($tracking['delivery_status'], self::NOT_FOUND_STATUS) != 0) {
                    return $tracking;
                }
            }
        }

        return null;
    }

    /**
     * @param TrackingNumber|InvoiceTrackingNumber $trackingNumber
     * @param int $courierId
     * @param array $data
     */
    private function updateTrackingNumber(
        TrackingNumber|InvoiceTrackingNumber $trackingNumber,
        int $courierId,
        array $data
    ): void {
        try {
            $delivered_date = null;
            if (isset($data['origin_info']['trackinfo'])) {
                foreach ($data['origin_info']['trackinfo'] as $trackInfo) {
                    if (isset($trackInfo['checkpoint_delivery_status']) &&
                        strcmp($trackInfo['checkpoint_delivery_status'], self::DELIVERED_STATUS) == 0) {
                        $delivered_date = Carbon::make($trackInfo['checkpoint_date'])->unix();
                    }
                }
            }

            $trackingNumber->update([
                'courier_id' => $courierId,
                'shipping_date' => isset($data['shipping_date']) ? Carbon::make($data['shipping_date'])->unix() : null,
                'received_date' => isset($data['origin_info']) && isset($data['origin_info']['received_date']) ?
                    Carbon::make($data['origin_info']['received_date'])->unix() : null,
                'delivered_date' => $delivered_date,
            ]);
        } catch (Exception $ex) {
            //Do Nothing
        }
    }

    /**
     * @param TrackingNumber|InvoiceTrackingNumber $trackingNumber
     * @return bool
     */
    public function checkNumber(TrackingNumber|InvoiceTrackingNumber $trackingNumber): bool
    {
        try {
            if ($trackingNumber->potential_couriers) {
                foreach ($trackingNumber->potential_couriers as $courierId) {
                    /** @var Courier $courier */
                    $courier = Courier::query()->where('id', $courierId)->first();
                    if ($courier) {
                        $this->createTracking($trackingNumber->tracking_number, $courier->name);
                        $data = $this->getTrackingNumberDetails($trackingNumber->tracking_number);
                        if ($data) {
                            $this->updateTrackingNumber($trackingNumber, $courierId, $data);
                            break;
                        }
                    }
                }
            }
        } catch (Exception $e) {
            return false;
        }

        return true;
    }

    /**
     * @return array
     */
    public function getAccountData(): ?array
    {
        try {
            curl_setopt($this->client, CURLOPT_URL, env('TRACKING_MORE_OLD_API_URL') .
                '/trackings/userinfo');
            curl_setopt($this->client, CURLOPT_POST, false);
            $response = json_decode((string)curl_exec($this->client), true);
            return $response && is_array($response) ? Arr::get($response, 'data') : null;
        } catch (Exception $ex) {
            //Do Nothing
        }
        
        return null;
    }
}
