<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\TrackingNumber;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\TrackingNumber\PackageItemsList;
use App\Http\Requests\Api\TrackingNumber\TrackingNumberCreate;
use App\Http\Resources\Api\TrackingNumber\TrackingNumberResource;
use App\Models\Auth\User;
use App\Models\TrackingNumber\TrackingNumber;
use App\Services\Balance\UserBalanceService;
use App\Services\Queue\SqsService;
use App\Services\TrackingMore\TrackingMore;
use App\Validators\ErrorList;
use Exception;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Class CreateTrackingNumberService
 * @package App\Services\Item
 * @SuppressWarnings(PHPMD)
 */
class CreateTrackingNumberService
{
    use ValidatesRequests;

    private $notFoundTrackingNumbers = [];
    private $isAlredyChecked = false;

    /**
     * @param TrackingNumberCreate $request
     * @param User $user
     * @return array
     */
    public function create(
        TrackingNumberCreate $request,
        User $user,
        TrackingMore $trackingMore
    ): array {
        $result = [
            ConstantHelper::RESPONSE_ALIAS_CREATED => [],
            ConstantHelper::RESPONSE_ALIAS_ERRORS => [],
        ];
        $data = $request->all();
        $trackingNumbers = array_filter(explode(',', Arr::get($data, 'trackingNumber')));
        foreach ($trackingNumbers as $trackingNumber) {
            $request->merge(['trackingNumber' => str_replace(' ', '', $trackingNumber)]);
            $data = $request->all();
            $rules = [
                'trackingNumber' => [
                    'alpha_num',
                    'min:8',
                    'max:40',
                    Rule::unique('tracking_numbers', 'tracking_number')
                        ->where('created_by_buyer', true),
                    $user->isBuyer() ? Rule::unique('tracking_numbers', 'tracking_number')
                        ->where('created_from_receipt', false)->whereNot('buyer_id', $user->id) : '',
                    Rule::unique('invoice_tracking_numbers', 'tracking_number')
                ],
            ];
            $validator = $this->getValidationFactory()->make(
                $request->all(),
                $rules,
                [
                    'trackingNumber.unique' => ErrorList::createErrorMessage(
                        ErrorList::UNIQUE_INVALID,
                        [
                            'value' => $trackingNumber,
                            'attribute' => 'Tracking number',
                        ],
                        'upc'
                    )
                ]
            );
            if ($validator->fails()) {
                $keys = $validator->getMessageBag()->keys();
                $result[ConstantHelper::RESPONSE_ALIAS_ERRORS][] = [
                    'field' => reset($keys),
                    'value' => $trackingNumber,
                    'message' => ucfirst($validator->getMessageBag()->first()),
                ];
            } else {
                $trackingNumberModel = TrackingNumber::query()->where('tracking_number', $trackingNumber)->first();

                if ($trackingNumberModel) {
                    $tracking = TrackingNumber::query()
                        ->where('tracking_number', $trackingNumberModel->tracking_number)
                        ->whereNotNull('receipt_id')
                        ->first();
                    $receipt = $tracking ? $tracking->receipt : null;

                    if ($tracking && (($receipt && !empty($data['buyerId']) && $data['buyerId'] != null &&
                        $data['buyerId'] != $receipt->buyer_id) ||
                        ($user->isBuyer() && $receipt && $user->id != $receipt->buyer_id))) {
                        $trackingNumberModel->update(['errors' => 1]);
                    } else {
                        $trackingNumberModel->update(['errors' => 0]);
                    }
                }

                if ($trackingNumberModel && !$trackingNumberModel->created_by_buyer) {
                    $trackingNumberModel->update(
                        [
                            'buyer_id' => $user->isBuyer() ? $user->id : $request['buyerId'],
                            'created_by_buyer' => true,
                            'created_by' => $user->id,
                            'created_from_receipt' => 0,
                        ]
                    );
                    $result[ConstantHelper::RESPONSE_ALIAS_CREATED][] =
                        new TrackingNumberResource($trackingNumberModel);
                    continue;
                }
                if ($this->checkTrackingNumberIsValid($trackingMore, $trackingNumber, $trackingNumbers, $result)) {
                    $this->createModel($result, $data, $user, $trackingMore);
                }
            }
        }

        return $result;
    }

    /**
     * @param array $result
     * @param array $data
     * @param User $user
     * @param TrackingMore $trackingMore
     * @return TrackingNumber|null
     */
    private function createModel(array &$result, array $data, User $user, TrackingMore $trackingMore): ?TrackingNumber
    {
        $trackingNumber = Arr::get($data, 'trackingNumber');
        $couriers = $trackingMore->getCourier($trackingNumber);
        $existingTrackingNumber = TrackingNumber::query()->where('tracking_number', $trackingNumber)->first();
        if ($existingTrackingNumber) {
            $existingTrackingNumber->update(
                [
                    'created_by' => !Arr::get($data, 'isReceipt') ? $user->id : null,
                    'created_by_buyer' => !Arr::get($data, 'isReceipt'),
                ]
            );
            $model = $existingTrackingNumber;
        } else {
            $trackingNumberBuyerId = !Arr::get($data, 'isReceipt') ? $user->id : null;
            $trackingNumberCreatedByBuyer = !Arr::get($data, 'isReceipt');
            if (($user->isAdmin() || $user->isManager()) && !Arr::get($data, 'isReceipt')) {
                $trackingNumberBuyerId = Arr::get($data, 'buyerId');
                $trackingNumberCreatedByBuyer = false;
            }
            $trackingExists = TrackingNumber::query()
                ->where('tracking_number', $trackingNumber)
                ->where('buyer_id', '!=', $trackingNumberBuyerId)
                ->first();
            $model = TrackingNumber::query()->create(
                [
                    'tracking_number' => $trackingNumber,
                    'buyer_id' => $trackingNumberBuyerId,
                    'created_by' => $user->id,
                    'created_by_buyer' => $trackingNumberCreatedByBuyer,
                    'courier_id' => $couriers ? $couriers[0] : null,
                    'potential_couriers' => $couriers ?? null,
                    'created_from_receipt' => Arr::get($data, 'isReceipt', false),
                    'errors' => $trackingExists ? true : false,
                    'otp' => Arr::get($data, 'otp'),
                ]
            );

            // replacedLog
        }


        if ($model) {
            $sqsService = new SqsService(config('sqs'));
            $sqsService->sendFifoMessage((string)$model->id);
            $result[ConstantHelper::RESPONSE_ALIAS_CREATED][] = new TrackingNumberResource($model);
        }

        return null;
    }

    /**
     * @param TrackingMore $trackingMore
     * @param string $trackingNumber
     * @param array $trackingNumbers
     * @param array $result
     * @return bool
     */
    private function checkTrackingNumberIsValid(
        TrackingMore $trackingMore,
        string $trackingNumber,
        array $trackingNumbers,
        array &$result
    ): bool {
        // TODO: remove this dirty hack and Mock service instead
        if (App::runningUnitTests()) {
            return true;
        }

        if (!$this->isAlredyChecked) {
            $this->notFoundTrackingNumbers = $trackingMore->getNotFoundTrackingNumbers($trackingNumbers);
            $this->isAlredyChecked = true;
        }
        if (array_search($trackingNumber, $this->notFoundTrackingNumbers) !== false) {
            $result[ConstantHelper::RESPONSE_ALIAS_ERRORS][] = [
                'field' => 'trackingNumber',
                'value' => $trackingNumber,
                'message' => MessagesList::TRACKING_NUMBER_NOT_FOUND,
            ];
            return false;
        }
        return true;
    }

    /**
     * @param TrackingNumber $trackingNumber
     * @param array $data
     * @param TrackingMore $trackingMore
     * @return TrackingNumber
     */
    public function update(TrackingNumber $trackingNumber, array $data, TrackingMore $trackingMore): TrackingNumber
    {
        DB::beginTransaction();
        try {
            $user = Auth::user();
            if ($user->isAdmin() || $user->isManager()) {
                $trackingMore->trackingNumbersData = $trackingMore->getTrackingNumbersData([$data['trackingNumber']]);
                $couriers = $trackingMore->getCourier($data['trackingNumber']);

                $allowData = [
                    'tracking_number' => $data['trackingNumber'],
                    'courier_id' => $couriers ? $couriers[0] : null,
                    'potential_couriers' => $couriers ? json_encode(array_slice($couriers, 1)) : null,
                ];
            } else {
                $allowData = [
                    'order_number' => Arr::get($data, 'orderNumber'),
                    'order_amount' => Arr::get($data, 'orderAmount'),
                ];
            }
            $trackingNumber->update(array_merge($allowData, [
                    'notes' => Arr::get($data, 'notes'),
                    'otp' => Arr::get($data, 'otp'),
            ]));

            $trackingNumber->refresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw new GeneralException(
                __('exceptions.backend.access.receipt.create_error'),
                $exception->getMessage()
            );
        }

        DB::commit();

        // replacedLog
        return $trackingNumber;
    }

    /**
     * @param TrackingNumber $trackingNumber
     * @param PackageItemsList $packageItemsList
     * @return Collection|LengthAwarePaginator
     */
    public function getPackageItems(
        TrackingNumber $trackingNumber,
        PackageItemsList $packageItemsList
    ): Collection|LengthAwarePaginator {
        /**
         * Front-end part needs pagination response even on empty result
         */
        if (!$trackingNumber->receipt) {
            return new LengthAwarePaginator(collect([])
                ->forPage(1, $packageItemsList->getPerPage()), 0, $packageItemsList->getPerPage(), 1);
        }
        return $trackingNumber->receipt->items()->paginate($packageItemsList->getPerPage());
    }

    /**
     * @param TrackingNumber $trackingNumber
     * @return bool
     */
    public function delete(TrackingNumber $trackingNumber): bool
    {
        DB::beginTransaction();
        try {
            if ($trackingNumber->transactionReward) {
                foreach ($trackingNumber->transactionReward as $reward) {
                    $reward->delete();
                }
            }

            if (!empty($trackingNumber->receipt_id) && !$trackingNumber->created_from_receipt) {
                $trackingNumber->update(['created_from_receipt' => true, 'created_by_buyer' => false]);
            } else {
                $trackingNumber->delete();
            }

            // recalculate because reward will decrease because tracking number is deleted
            (new UserBalanceService())->recalculateBalance($trackingNumber->buyer);

            // replacedLog
        } catch (Exception $e) {
            DB::rollBack();
            return false;
        }
        DB::commit();
        return true;
    }
}
