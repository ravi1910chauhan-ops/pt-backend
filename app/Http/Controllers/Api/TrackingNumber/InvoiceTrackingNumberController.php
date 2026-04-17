<?php

namespace App\Http\Controllers\Api\TrackingNumber;

use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TrackingNumber\InvoiceTrackingNumberCreate;
use App\Http\Resources\Api\TrackingNumber\InvoiceTrackingNumberResource;
use App\Models\Auth\User;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use App\Services\TrackingMore\TrackingMore;
use App\Services\TrackingNumber\InvoiceTrackingNumberService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class InvoiceTrackingNumberController extends Controller
{
    private InvoiceTrackingNumberService $service;

    public function __construct(InvoiceTrackingNumberService $service)
    {
        $this->service = $service;
    }

    /**
     * @param InvoiceTrackingNumber $item
     * @return Response
     */
    public function delete(InvoiceTrackingNumber $item): Response
    {
        $this->service->delete($item);
        return response("", 204);
    }

    /**
     * @param InvoiceTrackingNumberCreate $request
     * @param InvoiceTrackingNumberService $service
     * @param TrackingMore $trackingMore
     * @return InvoiceTrackingNumberResource
     */
    public function create(
        InvoiceTrackingNumberCreate $request,
        InvoiceTrackingNumberService $service,
        TrackingMore $trackingMore
    ): InvoiceTrackingNumberResource {
        /** @var User $user */
        $user = Auth::user();
        $existingTracking = InvoiceTrackingNumber::query()
            ->where('tracking_number', $request->get('trackingNumber'))
            ->whereNull('invoice_id')
            ->first();
        if ($existingTracking) {
            $existingTracking->created_by = $user->id;
            $existingTracking->save();
            $invoiceTracking = $existingTracking;
        } else {
            $invoiceTracking = $service->create($request->get('trackingNumber'), $user, $trackingMore);
        }
        if (!$invoiceTracking) {
            abort(404, MessagesList::TRACKING_NUMBER_NOT_FOUND);
        }
        return new InvoiceTrackingNumberResource($invoiceTracking);
    }
}
