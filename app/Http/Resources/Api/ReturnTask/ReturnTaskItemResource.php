<?php
namespace App\Http\Resources\Api\ReturnTask;

use App\Http\Resources\Api\File\FileResource;
use App\Http\Resources\Api\Item\ItemResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReturnTaskItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => (int)$this->id,
            'returnTaskId' => (int)$this->return_task_id,
            'item' => $this->item ? new ItemResource($this->item) : null,
            'description' => $this->description,
            'quantity' => (int)$this->quantity,
            'type' => (int)$this->type,
            'serials' => ReturnTaskSerialResource::collection(
                $this->serials
            ),
            'files' => $this->fileRelations ? FileResource::collection($this->fileRelations) : null,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
