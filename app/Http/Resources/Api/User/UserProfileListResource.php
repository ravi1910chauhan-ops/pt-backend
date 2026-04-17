<?php
namespace App\Http\Resources\Api\User;

use App\Models\Auth\User;
use App\Models\Profile\UserProfile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserProfileListResource extends JsonResource
{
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
        $response = [
            'id' => (int)$this->id,
            'userId' => (int)$this->uid,
            'role' => (int)$this->role_id,
            'email' => $this->email,
            'wholesaler' => (bool)$profile->wholesaler,
            'firstName' => $profile->first_name,
            'lastName' => $profile->last_name,
            'businessName' => $profile->business_name,
            'dateOfBirth' => $profile->date_of_birth ? Carbon::make($profile->date_of_birth)->toDateString() : null,
            'socialSecurity' => $profile->social_security,
            'address' => $profile->address,
            'address2' => $profile->address2,
            'apt' => $profile->apt,
            'city' => $profile->city,
            'state' => $profile->state,
            'country' => $profile->country,
            'zip' => (string)$profile->zip,
            'cellPhone' => $profile->cell_phone,
            'workPhone' => $profile->work_phone,
            'emailVerified' => !empty($this->email_verified_at),
            'phoneVerified' => !empty($this->phone_verified_at),
            'notificationsReceiving' => (bool)$profile->notifications_receiving,
            'totalLogins' => (int)$this->total_logins,
            'balance' => (double)$this->balance,
            'status' => (int)$this->status,
            'disabled' => in_array($this->status, [User::STATUS_BLOCKED,User::STATUS_NEW, User::STATUS_DELETED]),
            'referralSource' => $profile->referral_source,
            'reasonForJoin' => (int)$profile->reason_for_join,
            'createdBy' => (int)$this->created_by,
            'createdByUid' => (int)$this->created_by_uid,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
            'achInfo' => null,
            'permissions' => [],
            'newEmail' => (bool)$this->new_email_request_exists,
            'canBeDeleted' => (bool)$this->can_be_deleted,
        ];

        return $response;
    }
}
