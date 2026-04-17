<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\ReturnTask;

use App\Models\Auth\User;
use App\Models\File\FileRelation;
use App\Models\Receipt\Receipt;
use App\Models\ReturnTask\ReturnTask;
use App\Models\ReturnTask\ReturnTaskItem;
use App\Models\ReturnTask\ReturnTaskItemSerial;
use App\Models\RmaTracking\RmaTrackingNumber;
use App\Models\RmaTracking\RmaTrackingNumberItem;
use App\Services\Ticket\TicketHistoryService;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class ReturnTaskService
 * @SuppressWarnings(PHPMD)
 * @package App\Services\ReturnTask
 */
class ReturnTaskService
{
    /**
     * @param array $data
     * @param User $user
     * @return ReturnTask|null
     */
    public function create(array $data, User $user): ?ReturnTask
    {
        DB::beginTransaction();
        try {
            /** @var Receipt $receipt */
            $receipt = Receipt::query()->where('id', $data['receiptId'])->first();
            /** @var ReturnTask $returnTask */
            $returnTask = ReturnTask::query()->create(
                [
                    'receipt_id' => $data['receiptId'],
                    'created_by' => $user->id,
                    'warehouse_id' => $receipt ? $receipt->warehouse_id : null,
                    'status' => ReturnTask::STATUS_READY,
                ]
            );
            $this->createItemRelations($returnTask, $data);
        } catch (Exception $exception) {
            DB::rollBack();
            App::abort(500, $exception->getMessage());
        }

        DB::commit();
        return $returnTask;
    }

    /**
     * @param ReturnTask $returnTask
     * @param array $data
     * @return ReturnTask|null
     */
    public function update(ReturnTask $returnTask, array $data): ?ReturnTask
    {
        DB::beginTransaction();
        try {
            $this->createItemRelations($returnTask, $data);
            $this->createRmaTrackingRelations($returnTask, $data);
        } catch (Exception $exception) {
            DB::rollBack();
            App::abort(500, $exception->getMessage());
        }
        DB::commit();
        $returnTask->refresh();
        return $returnTask;
    }

    /**
     * @param ReturnTask $returnTask
     * @param array $data
     * @return ReturnTask
     */
    public function change(ReturnTask $returnTask, array $data): ReturnTask
    {
        $status = Arr::get($data, 'status');
        if ($status) {
            $returnTask->status = Arr::get($data, 'status');
            $returnTask->save();
        }
        return $returnTask;
    }

    /**
     * @param ReturnTask $returnTask
     * @return bool
     */
    public function delete(ReturnTask $returnTask): bool
    {
        $returnTask->delete();
        return true;
    }

    /**
     * @param ReturnTask $returnTask
     * @param array $itemIds
     * @param array $ids
     * @return void
     */
    private function deleteItemRelations(ReturnTask $returnTask, array $itemIds, array $ids): void
    {
        if (empty($itemIds) && empty($ids)) {
            $returnTask->items()->delete();
        }
        if (!empty($itemIds)) {
            $returnTask->items()->whereNotIn('item_id', $itemIds)->delete();
        }
        if (!empty($ids)) {
            $returnTask->items()->whereNotIn('id', $ids)->delete();
        }
    }

    /**
     * @param ReturnTask $returnTask
     * @param array $data
     * @return void
     */
    private function createItemRelations(ReturnTask $returnTask, array $data): void
    {
        $imageIds = [];
        $items = Arr::get($data, 'items', []);
        $itemIds = collect($items)->pluck('itemId')->flatten(1)->toArray();
        $ids = collect($items)->pluck('id')->flatten(1)->toArray();
        foreach ($itemIds as $key => $itemId) {
            if (is_null($itemId)) {
                unset($itemIds[$key]);
            }
        }

        // Because there is no relation between file and return task
        // and only is relation between file and return task item
        // we need to get all return_task_id and delete all relations with the files
        // later in a code new relations with the files will be created
        $previousReturnTaskItemIds = ReturnTaskItem::where(['return_task_id' => $returnTask->id])
            ->pluck('id')->flatten(1)->toArray();
        FileRelation::query()
            ->whereIn('model_id', $previousReturnTaskItemIds) // images are attached to return_task_items
            ->where('model', FileRelation::MODEL_RETURN_TASK)
            ->delete();

        $this->deleteItemRelations($returnTask, $itemIds, $ids);

        foreach ($items as $item) {
            $id = Arr::get($item, 'id');
            $serialIds = Arr::get($item, 'serials', []);
            if (is_null($serialIds)) {
                $serialIds = [];
            }
            $quantity = Arr::get($item, 'quantity');
            if ($item['type'] == ReturnTaskItem::TYPE_EMPTY) {
                $quantity = null;
            }

            $content = [
                'item_id' => Arr::get($item, 'itemId'),
                'return_task_id' => $returnTask->id,
                'type' => $item['type'],
            ];

            if ($id) {
                $content['id'] = $id;
                $returnTaskItem = ReturnTaskItem::query()->updateOrCreate($content);
            } else {
                $returnTaskItem = ReturnTaskItem::query()->create($content);
            }
            $returnTaskItem->quantity = $quantity;
            $returnTaskItem->description = Arr::get($item, 'description');
            $returnTaskItem->update();

            if (!empty($serialIds)) {
                ReturnTaskItemSerial::query()->whereIn('id', $serialIds)
                    ->update(['return_task_item_id' => $returnTaskItem->id]);
            }
            // delete serials that vere attached to this item in previus requests,
            // but its serial ids are not passed in current request
            ReturnTaskItemSerial::query()
                ->where('return_task_item_id', $returnTaskItem->id)
                ->whereNotIn('id', $serialIds)
                ->delete();

            $fileIds = Arr::get($item, 'files') ?? [];
            foreach ($fileIds as $fileId) {
                FileRelation::create(
                    [
                        'model' => FileRelation::MODEL_RETURN_TASK,
                        'model_id' => $returnTaskItem->id,
                        'file_id' => $fileId,
                    ]
                );
            }
        }
    }

    /**
     * @param ReturnTask $returnTask
     * @param array $data
     * @return void
     */
    private function createRmaTrackingRelations(ReturnTask $returnTask, array $data): void
    {
        $rmaTrackingNumbers = Arr::get($data, 'rmaTrackingNumbers', []);
        $rmaTrackingNumberIds = collect($rmaTrackingNumbers)->pluck('rmaTrackingId')->flatten(1);
        RmaTrackingNumberItem::where('rma_tracking_numbers.return_task_id', $returnTask->id)
            ->join('rma_tracking_numbers', 'rma_tracking_numbers.id', 'rma_tracking_id')
            ->delete();
        $returnTask->rmaTrackings()->whereNotIn('id', $rmaTrackingNumberIds)->delete();
        foreach ($rmaTrackingNumbers as $rmaTrackingNumber) {
            if (count($rmaTrackingNumber['items']) == 0 && $returnTask->status === ReturnTask::STATUS_SENT) {
                RmaTrackingNumber::query()->where('id', $rmaTrackingNumber['rmaTrackingId'])->delete();
                continue;
            }
            $rmaTrackingNumberModel =
                $this->createOrGetRmaTrackingNumber($returnTask, $rmaTrackingNumber['rmaTrackingId']);
            if ($rmaTrackingNumberModel) {
                foreach ($rmaTrackingNumber['items'] as $item) {
                    RmaTrackingNumberItem::query()->updateOrCreate([
                        'rma_tracking_id' => $rmaTrackingNumberModel->id,
                        'return_item_id' => $item['returnItemId'],
                        'return_serial_id' => Arr::get($item, 'serial'),
                        'quantity' => Arr::get($item, 'quantity'),
                    ]);
                }
            }
        }
    }

    /**
     * @param ReturnTask $returnTask
     * @param int $rmaTrackingId
     * @return RmaTrackingNumber|null
     */
    private function createOrGetRmaTrackingNumber(
        ReturnTask $returnTask,
        int $rmaTrackingId
    ): ?RmaTrackingNumber {
        $rmaTrackingNumber = RmaTrackingNumber::query()
            ->where('return_task_id', $returnTask->id)
            ->where('id', $rmaTrackingId)
            ->first();
        if ($rmaTrackingNumber) {
            return $rmaTrackingNumber;
        }

        $rmaTrackingNumber = RmaTrackingNumber::query()->where('id', $rmaTrackingId)->first();
        if ($rmaTrackingNumber) {
            $rmaTrackingNumber = RmaTrackingNumber::query()->create([
                'return_task_id' => $returnTask->id,
                'tracking_number' => $rmaTrackingNumber->tracking_number,
                'notes' => $rmaTrackingNumber->notes,
                'created_by' => $rmaTrackingNumber->created_by,
            ]);
            return $rmaTrackingNumber;
        }

        return null;
    }

    /**
     * @param array $data
     * @param TicketHistoryService $ticketHistoryService
     * @return void
     */
    public function changeReturnTaskStatusBulk(
        array $data,
        TicketHistoryService $ticketHistoryService
    ): void {
        $data = Arr::get($data, 'ids', []);
        $this->changeStatusToSent($data, $ticketHistoryService);
        $this->changeStatusToTicket($data, $ticketHistoryService);
    }

    /**
     * @param array $data
     * @return void
     */
    private function changeStatusToSent(array $data, TicketHistoryService $ticketHistoryservice): void
    {
        foreach ($data as $id) {
            $returnTask = ReturnTask::query()->where('id', $id)
                ->first();
            $returnTaskItems = $returnTask->items;
            $rma = RmaTrackingNumber::query()->where('return_task_id', $returnTask->id)
                ->first();
            $rmaItemsIds = [];
            if ($rma) {
                $rmaItems = $rma->rmaItems;
                foreach ($rmaItems as $rmaItem) {
                    $rmaItemsIds[] = $rmaItem->return_item_id;
                }
            }
            if (is_countable($returnTaskItems)) {
                $totalItems = count($returnTaskItems);
                $addedToRma = 0;
                foreach ($returnTaskItems as $returnTaskItem) {
                    if (in_array($returnTaskItem->item_id, $rmaItemsIds)) {
                        $addedToRma++;
                    }
                }
                if ($totalItems == $addedToRma) {
                    $returnTask->status = ReturnTask::STATUS_SENT;
                    $returnTask->update();

                    //send messages Completed
                    $data = ['message' => $this->makeMessageSent($returnTask)];
                    $this->sendTicketMessage($returnTask, $data, $ticketHistoryservice);
                }
            }
        }
    }

    /**
     * @param array $data
     * @return void
     */
    private function changeStatusToTicket(array $data, TicketHistoryService $ticketHistoryservice): void
    {
        foreach ($data as $id) {
            $returnTask = ReturnTask::query()->where('id', $id)
                ->first();
            $returnTaskItems = $returnTask->items;
            $rma = RmaTrackingNumber::query()->where('return_task_id', $returnTask->id)
                ->first();
            $rmaItemsIds = [];
            if ($rma) {
                $rmaItems = $rma->rmaItems;
                foreach ($rmaItems as $rmaItem) {
                    $rmaItemsIds[] = $rmaItem->return_item_id;
                }
            }
            if (is_countable($returnTaskItems)) {
                $totalItems = count($returnTaskItems);
                $addedToRma = 0;
                $itemsNotAdded = [];
                foreach ($returnTaskItems as $returnTaskItem) {
                    if (in_array($returnTaskItem->item_id, $rmaItemsIds)) {
                        $addedToRma++;
                    } else {
                        $itemsNotAdded[] = $returnTaskItem;
                    }
                }
                if ($totalItems != $addedToRma) {
                    $returnTask->status = ReturnTask::STATUS_TICKET;
                    $returnTask->update();

                    //send messages Partly Completed
                    $data = ['message' => $this->makeMessageTicket($returnTask, $itemsNotAdded)];
                    $this->sendTicketMessage($returnTask, $data, $ticketHistoryservice);
                }
            }
        }
    }

    /**
     * @param ReturnTask $returnTask
     * @param array $data
     * @param TicketHistoryService $ticketHistoryservice
     * @return void
     */
    private function sendTicketMessage(
        ReturnTask $returnTask,
        array $data,
        TicketHistoryService $ticketHistoryservice
    ): void {
        if ($returnTask->ticket) {
            $user = Auth::user();
            $ticketHistoryservice->create($returnTask->ticket, $data, $user);
        }
    }

    /**
     * @param ReturnTask $returnTask
     * @return string
     * @SuppressWarnings(PHPMD)
     */
    private function makeMessageSent(ReturnTask $returnTask): string
    {
        $message = "The following task has been completed:\r\n";
        $message .= 'Return Task ID:' . $returnTask->id . "\r\n";

        //Original Tracking Numbers
        //Tracking Number: the tracking number of the return task
        $trackingNumber = $returnTask->trackingNumber;
        if ($trackingNumber) {
            $message .= 'Tracking Number:' . $trackingNumber->tracking_number . "\r\n";
        }

        //Return Tracking Numbers
        //RMA Tracking Number: the RMA tracking number of the return task
        $rmaTrackingNumbers = RmaTrackingNumber::query()->where('return_task_id', $returnTask->id)
            ->get();
        foreach ($rmaTrackingNumbers as $key => $rmaTrackingNumber) {
            $message .= 'RMA Tracking Number' . (count($rmaTrackingNumbers) > 1 ? ' #' . ($key + 1) : '') .':'
                . $rmaTrackingNumber->tracking_number . "\r\n";
        }

        //Items
        //Quantity:
        //Item:
        /*
            IF there is a UPC: {Current UPC code of the item}
            IF there is a Model, AND there is NO UPC: {Current Model of the item}
            IF there is NO UPC and Model: {Description of the current item}
        */
        $count = 0;
        $total = 0;
        foreach ($rmaTrackingNumbers as $rmaTrackingNumber) {
            $rmaItems = $rmaTrackingNumber->rmaItems;
            foreach ($rmaItems as $key => $rmaItem) {
                $count++;
            }
            foreach ($rmaItems as $key => $rmaItem) {
                $item = $rmaItem->returnItem->item;
                $content = !empty($item->upc) ? $item->upc : null;
                $content = empty($content) ? $item->model : $content;
                $content = empty($content) ? $item->description : $content;
                $message .= 'Quantity:' . $rmaItem->quantity . "\r\n";
                $message .= 'Item'.($count > 1 ? ' #' . ($total + 1) : '')
                    .':' . $content . "\r\n";
                $total++;
            }
        }

        //Serial number N:
        $count = 0;
        $total = 0;
        foreach ($rmaTrackingNumbers as $rmaTrackingNumber) {
            $rmaItems = $rmaTrackingNumber->rmaItems;
            foreach ($rmaItems as $key => $rmaItem) {
                $count++;
            }
            foreach ($rmaItems as $key => $rmaItem) {
                $serial = $rmaItem->returnSerial;
                $message .= 'Serial number' . ($count > 1 ? ' #' . ($total + 1) : '') .':'
                    . $serial->serial . "\r\n";
                $total++;
            }
        }

        return $message;
    }

    /**
     * @param ReturnTask $returnTask
     * @param array $itemsNotAdded
     * @return string
     * @SuppressWarnings(PHPMD)
     */
    private function makeMessageTicket(ReturnTask $returnTask, array $itemsNotAdded): string
    {
        $message = "The following task has been partly completed:\r\n";
        $message .= 'Return Task ID:' . $returnTask->id . "\r\n";

        //Original Tracking Numbers
        //Tracking Number: the tracking number of the return task
        $trackingNumber = $returnTask->trackingNumber;
        if ($trackingNumber) {
            $trackingNumber = $returnTask->trackingNumber;
            $message .= 'Tracking Number:' . $trackingNumber->tracking_number . "\r\n";
        }

        //Return Tracking Numbers
        //RMA Tracking Number: the RMA tracking number of the return task
        $rmaTrackingNumbers = RmaTrackingNumber::query()->where('return_task_id', $returnTask->id)
            ->get();
        foreach ($rmaTrackingNumbers as $key => $rmaTrackingNumber) {
            $message .= 'RMA Tracking Number' . (count($rmaTrackingNumbers) > 1 ? ' #' . ($key + 1) : '') .':'
                . $rmaTrackingNumber->tracking_number . "\r\n";
        }

        //Items
        //Quantity:
        //Item:
        /*
            IF there is a UPC: {Current UPC code of the item}
            IF there is a Model, AND there is NO UPC: {Current Model of the item}
            IF there is NO UPC and Model: {Description of the current item}
        */
        $count = 0;
        $total = 0;
        foreach ($rmaTrackingNumbers as $rmaTrackingNumber) {
            $rmaItems = $rmaTrackingNumber->rmaItems;
            foreach ($rmaItems as $key => $rmaItem) {
                $count++;
            }
            foreach ($rmaItems as $key => $rmaItem) {
                $item = $rmaItem->returnItem->item;
                $content = !empty($item->upc) ? $item->upc : null;
                $content = empty($content) ? $item->model : $content;
                $content = empty($content) ? $item->description : $content;
                $message .= 'Quantity:' . $rmaItem->quantity . "\r\n";
                $message .= 'Item'.($count > 1 ? ' #' . ($total + 1) : '')
                    .':' . $content . "\r\n";
                $total++;
            }
        }

        //Serial number:
        $count = 0;
        $total = 0;
        foreach ($rmaTrackingNumbers as $rmaTrackingNumber) {
            $rmaItems = $rmaTrackingNumber->rmaItems;
            foreach ($rmaItems as $key => $rmaItem) {
                $count++;
            }
            foreach ($rmaItems as $key => $rmaItem) {
                $serial = $rmaItem->returnSerial;
                $message .= 'Serial number' . ($count > 1 ? ' #' . ($total + 1) : '') .':'
                    . $serial->serial . "\r\n";
                $total++;
            }
        }

        $message .= "\r\nThe following package needs to be returned: \r\n";
        $message .= 'Receipt ID:' . $returnTask->receipt_id . "\r\n";
        $message .= 'Buyer ID:' . $returnTask->receipt->buyer_id . "\r\n";
        $message .= 'Return Task ID:' . $returnTask->id . "\r\n";
        $message .= 'Tracking Number:' . $returnTask->trackingNumber->tracking_number . "\r\n";
        $message .= 'Created:' . Carbon::make($returnTask->created_at)->format('m/d/Y H:i:s A') . "\r\n";
        $message .= "Returned Items:\r\n";

        foreach ($itemsNotAdded as $key => $item) {
            $content = !empty($item->item->upc) ? $item->item->upc : null;
            $content = empty($content) ? $item->item->model : $content;
            $content = empty($content) ? $item->item->description : $content;

            /*
                Do not display for the “Empty package” type
                Value: “{Q-ty of the current Item from the return task} of
                {Total of the current Item from the return task)”
                Display “of {Total of the current Item from the return task)” ONLY for the “Item Damage” type
            */
            if ($item->type != ReturnTaskItem::TYPE_EMPTY &&
                $item->type != ReturnTaskItem::TYPE_DAMAGE &&
                $item->type != ReturnTaskItem::TYPE_BUYER_REQUEST) {
                $message .= 'Quantity:' . $item->quantity . "\r\n";
            }
            if ($item->type == ReturnTaskItem::TYPE_DAMAGE || $item->type == ReturnTaskItem::TYPE_BUYER_REQUEST) {
                $message .= 'Quantity:' . $item->item->inventory . "\r\n";
            }

            $message .= 'Item #' . ($key + 1) .':' . $content . "\r\n";
            $message .= 'Type:' . ReturnTaskItem::getTypeName($item->type) . "\r\n";
            if ($item->type != ReturnTaskItem::TYPE_EMPTY &&
                $item->type != ReturnTaskItem::TYPE_WRONG && $item->description) {
                $message .= 'Description:' . $item->description . "\r\n";
            }
        }

        $message .= "\r\nPlease attach a return label (preferably a PDF), ASAP.\r\n" .
            "We can have this returned for you.\r\n" .
            "Thank you for your cooperation.\r\n";

        return $message;
    }

    /**
     * @param Receipt $receipt
     * @return ReturnTask|null
     */
    public function getReceiptLastReturnTask(Receipt $receipt): ?ReturnTask
    {
        return ReturnTask::query()->where('receipt_id', $receipt->id)
            ->where('warehouse_id', $receipt->warehouse_id)
            ->orderBy('created_at', 'DESC')
            ->first();
    }
}
