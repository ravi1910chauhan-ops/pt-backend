<?php
namespace App\Http\Resources\Api\File;

use App\Models\File\File;
use App\Models\File\FileRelation;
use App\Services\File\FileService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        /** @var File $file */
        $file = $this;
        if ($this->resource instanceof FileRelation) {
            $file = $this->file;
        }
        return [
            'id'    => $file->id,
            'url' => (new FileService)->getSecureLink($file->url),
            'urlModified' => $file->url_modified ? (new FileService)->getSecureLink($file->url_modified) : null,
            'filename' => basename($file->url),
            'filesize' => intval($file->file_size),
            'filesizeModified' => intval($file->file_size_modified),
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
