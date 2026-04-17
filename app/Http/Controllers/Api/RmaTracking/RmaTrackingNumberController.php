<?php

namespace App\Http\Controllers\Api\RmaTracking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RmaTracking\RmaTrackingChange;
use App\Http\Requests\Api\RmaTracking\RmaTrackingCreate;
use App\Http\Resources\Api\RmaTracking\RmaTrackingResource;
use App\Models\Auth\User;
use App\Models\RmaTracking\RmaTrackingNumber;
use App\Services\RmaTracking\RmaTrackingService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class RmaTrackingNumberController extends Controller
{

    /**
     * @param RmaTrackingCreate $request
     * @param RmaTrackingService $service
     * @return RmaTrackingResource
     */
    public function create(RmaTrackingCreate $request, RmaTrackingService $service): RmaTrackingResource
    {
        /** @var User $user */
        $user = Auth::user();
        return new RmaTrackingResource($service->create($request->all(), $user));
    }

    public function change(
        RmaTrackingNumber $rma,
        RmaTrackingChange $rmaTrackingChange,
        RmaTrackingService $service
    ): RmaTrackingResource {
        return new RmaTrackingResource($service->change($rma, $rmaTrackingChange->all()));
    }

    /**
     * @param RmaTrackingNumber $item
     * @param RmaTrackingService $service
     * @return Response
     */
    public function delete(RmaTrackingNumber $item, RmaTrackingService $service): Response
    {
        $service->delete($item);
        return response("", 204);
    }
}
