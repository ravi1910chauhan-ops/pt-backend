<?php
namespace App\Http\Resources\Api\Search;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SearchResource extends JsonResource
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
            'uid' => $this->uid,
            'firstName' => $this->first_name,
            'lastName' => $this->last_name,
            'businessName' => $this->business_name,
            'email' => $this->email,
            'sku' => $this->sku,
            'upc' => $this->upc,
            'trackingNumber' => $this->tracking_number,
            'createdAt' => (int)$this->created,
            'entity' => $this->entity,
        ];
    }
}
