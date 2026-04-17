<?php
namespace App\Http\Resources\Api\Csv\User;

use App\Http\Resources\Traits\ExportTrait;
use App\Models\Profile\UserProfile;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserCsvResource extends JsonResource
{
    use ExportTrait;

    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        /** @var UserProfile $profile */
        $profile = $this->profile;
        $geoService = new GeoService();
        return [
            'ID' => (int)$this->uid,
            'Role' => $this->getRoleName(),
            'Email' => $this->email,
            'Wholesaler' => (bool)$profile->wholesaler,
            'Balance' => (double)$this->balance,
            'First name' => $profile->first_name,
            'Last name' => $profile->last_name,
            'Business name' => $profile->business_name,
            'Cell phone' => $profile->cell_phone,
            'Work phone' => $profile->work_phone,
            'Notifications receiving' => (bool)$profile->notifications_receiving,
            'Total logins' => (int)$this->total_logins,
            'Created' => date('m/d/Y h:i A', $geoService->getUserTimestamp(strtotime($this->created_at))),
        ];
    }
}
