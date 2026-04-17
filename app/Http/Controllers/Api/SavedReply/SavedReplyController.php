<?php

namespace App\Http\Controllers\Api\SavedReply;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SavedReply\SavedReplyCreate;
use App\Http\Requests\Api\SavedReply\SavedReplyList;
use App\Http\Resources\Api\SavedReply\SavedReplyResource;
use App\Models\SavedReply\SavedReply;
use App\Services\SavedReply\SavedReplyService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class SavedReplyController extends Controller
{

    /**
     * @param SavedReplyCreate $request
     * @param SavedReplyService $service
     * @return SavedReplyResource
     */
    public function create(SavedReplyCreate $request, SavedReplyService $service): SavedReplyResource
    {
        return new SavedReplyResource($service->create($request->all()));
    }

    /**
     * @param SavedReply $item
     * @param SavedReplyCreate $request
     * @param SavedReplyService $service
     * @return SavedReplyResource
     */
    public function update(SavedReply $item, SavedReplyCreate $request, SavedReplyService $service): SavedReplyResource
    {
        return new SavedReplyResource($service->update($item, $request->all()));
    }

    /**
     * @param SavedReplyList $request
     * @return AnonymousResourceCollection
     */
    public function list(SavedReplyList $request): AnonymousResourceCollection
    {
        return SavedReplyResource::collection(
            SavedReply::query()->orderBy('created_at', 'ASC')->paginate($request->getPerPage())
        );
    }

    /**
     * @param SavedReply $item
     * @param SavedReplyService $service
     * @return Response
     */
    public function delete(SavedReply $item, SavedReplyService $service): Response
    {
        $service->delete($item);
        return response("", 204);
    }
}
