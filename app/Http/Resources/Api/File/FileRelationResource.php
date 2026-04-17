<?php
namespace App\Http\Resources\Api\File;

use App\Services\File\FileService;
use Illuminate\Http\Resources\Json\JsonResource;

class FileRelationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id'    => $this->file ? $this->file->id : null,
            'url' => $this->file ? (new FileService)->getSecureLink($this->file->url) : null,
            'urlModified' => $this->file  && $this->file->url_modified ?
                (new FileService)->getSecureLink($this->file->url_modified) : null,
            'filename' => $this->file ? basename($this->url) : null,
            'filesize' => $this->file ? intval($this->file_size) : null,
            'filesizeModified' => $this->file ? intval($this->file_size_modified) : null,
        ];
    }
}
