<?php

namespace App\Http\Controllers\Api\BoxType;

use App\Exceptions\Services\BoxType\BoxTypeDeleteException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BoxType\BoxTypeCreate;
use App\Http\Requests\Api\BoxType\BoxTypeList;
use App\Http\Requests\Api\BoxType\BoxTypeUpdate;
use App\Http\Resources\Api\BoxType\BoxTypeResource;
use App\Models\BoxType\BoxType;
use App\Services\BoxType\BoxTypeService;

class BoxTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list(BoxTypeList $request)
    {
        return BoxTypeResource::collection(
            BoxType::filter($request->all())
                ->byOrder('name', $request->getSortOrder(), $request->getSortField(), 'asc')
                ->paginate($request->getPerPage())
        );
    }

    /**
     * Create new box type
     */
    public function create(BoxTypeCreate $request, BoxTypeService $service)
    {
        return new BoxTypeResource($service->create($request->all()));
    }

    /**
     * Display the specified resource.
     */
    public function view(BoxType $boxType): BoxTypeResource
    {
        return new BoxTypeResource($boxType);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BoxTypeUpdate $request, BoxType $boxType, BoxTypeService $service)
    {
        $boxType = $service->update($boxType, $request->all());
        return new BoxTypeResource($boxType);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(BoxType $boxType, BoxTypeService $service)
    {
        try {
            $service->delete($boxType);
        } catch (BoxTypeDeleteException $exception) {
            abort(403, $exception->getMessage());
        }

        return response("", 204);
    }
}
