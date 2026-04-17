<?php

namespace App\Http\Controllers\Api\File;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\File\FileDelete;
use App\Http\Requests\Api\File\FileUpload;
use App\Http\Resources\Api\File\FileResource;
use App\Models\File\File;
use App\Models\File\FileRelation;
use App\Services\File\FileService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class FileController extends Controller
{
    /**
     * @param FileUpload $fileUpload
     * @param FileService $service
     * @return ImageResource
     */
    public function upload(FileUpload $fileUpload, FileService $service): FileResource
    {
        $service->addYearToAlias = true;
        $service->addMonthToAlias = true;
        return new FileResource($service->upload($fileUpload->all()));
    }

    /**
     * @param File $item
     * @return FileResource
     */
    public function view(File $item): FileResource
    {
        return new FileResource($item);
    }

    /**
     * @param FileDelete $request
     * @return Response
     */
    public function delete(FileDelete $request): Response
    {
        DB::beginTransaction();
        try {
            $item = File::where('id', $request->get('id'))->firstOrFail();
            foreach (FileRelation::where('file_id', $request->get('id'))->get() as $fileRelation) {
                $fileRelation->delete();
            }
            $item->delete();
        } catch (GeneralException $e) {
            DB::rollBack();
            return response("", 204);
        }

        DB::commit();

        return response("", 204);
    }
}
