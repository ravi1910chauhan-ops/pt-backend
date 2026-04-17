<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Auth;

use App\Exceptions\MessagesList;
use App\Models\Auth\User;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

/**
 * Class UpdateUserService
 * @package App\Services\Auth
 */
class UpdateUserService
{
    public const CHANGE_EMAIL_ROLES = [User::ROLE_ADMIN, User::ROLE_MANAGER];

    private ChangeEmailService $changeEmailService;

    public function __construct(ChangeEmailService $changeEmailService)
    {
        $this->changeEmailService = $changeEmailService;
    }

    /**
     * @param User $user
     * @param $data
     * @return User
     */
    public function update(User $user, $data): User
    {
        $fields = [
            'role_id' => $data['role'],
            'phone_verified_at' => $data['cellPhone'] != $user->profile->cell_phone
                ? null
                : $user->phone_verified_at,
            'phone_verification_requests' => $data['cellPhone'] != $user->profile->cell_phone
                ? 0
                : (int)$user->phone_verification_requests,
            'updated_at' => time(),
        ];

        if (in_array($data['role'], [User::ROLE_ADMIN, User::ROLE_MANAGER, User::ROLE_RECEIVER])) {
            $fields['warehouse_bin_id'] = Arr::get($data, 'warehouseBinId', null);
        } else {
            $fields['warehouse_bin_id'] = null;
        }

        if (isset($data['userId'])) {
            $fields['uid'] = $data['userId'];
        }
        $user->update($fields);

        $this->changeEmail($user, $data['email']);

        $user->profile->update(
            [
                'first_name' => $data['firstName'],
                'last_name' => $data['lastName'],
                'business_name' => Arr::get($data, 'businessName'),
                'date_of_birth' => Carbon::make(Arr::get($data, 'dateOfBirth')),
                'social_security' => Arr::get($data, 'socialSecurity'),
                'address' => Arr::get($data, 'address'),
                'address2' => Arr::get($data, 'address2'),
                'apt' => Arr::get($data, 'apt'),
                'country' => Arr::get($data, 'country'),
                'city' => Arr::get($data, 'city'),
                'state' => Arr::get($data, 'state'),
                'cell_phone' => Arr::get($data, 'cellPhone'),
                'work_phone' => Arr::get($data, 'workPhone'),
                'reason_for_join' => Arr::get($data, 'reasonForJoin', User::JOIN_REASON_CREDIT_POINTS),
                'referral_source' => Arr::get($data, 'referralSource'),
                'zip' => Arr::get($data, 'zip'),
                'wholesaler' => isset($data['wholesaler']) ? (bool)$data['wholesaler'] : false,
                'notifications_receiving' => isset($data['notificationsReceiving']) ?
                    (bool)$data['notificationsReceiving'] : true,
            ]
        );
        return $user;
    }

    public function updateCurrent(User $user, $data): User
    {
        $user->update(
            [
                'phone_verified_at' => $data['cellPhone'] != $user->profile->cell_phone
                    ? null
                    : $user->phone_verified_at,
                'phone_verification_requests' => $data['cellPhone'] != $user->profile->cell_phone
                    ? 0
                    : (int)$user->phone_verification_requests,
                'updated_at' => time(),
            ]
        );

        $user->profile->update(
            [
                'first_name' => $data['firstName'],
                'last_name' => $data['lastName'],
                'business_name' => Arr::get($data, 'businessName'),
                'date_of_birth' => Carbon::make(Arr::get($data, 'dateOfBirth')),
                'social_security' => Arr::get($data, 'socialSecurity'),
                'address' => $data['address'],
                'address2' => Arr::get($data, 'address2'),
                'apt' => Arr::get($data, 'apt'),
                'country' => Arr::get($data, 'country'),
                'city' => $data['city'],
                'state' => Arr::get($data, 'state'),
                'cell_phone' => Arr::get($data, 'cellPhone'),
                'work_phone' => Arr::get($data, 'workPhone'),
                'zip' => $data['zip'],
                'notifications_receiving' => isset($data['notificationsReceiving']) ?
                    (bool)$data['notificationsReceiving'] : true,
            ]
        );
        return $user;
    }

    /**
     * @param User $user
     * @param string $newEmail
     */
    private function changeEmail(User $user, string $newEmail): void
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        if ($newEmail != $user->email && !$this->checkChangeEmailPermission($currentUser, $user)) {
            abort(403, MessagesList::FORBIDDEN);
        }

        if ($newEmail != $user->email) {
            $token = $this->changeEmailService->generateToken($user, $newEmail);
            $this->changeEmailService->sendMessages($user, $token);
        }
    }

    /**
     * @param User $user
     * @param User|null $changeUser
     * @return bool
     */
    private function checkChangeEmailPermission(User $user, ?User $changeUser): bool
    {
        if ($changeUser && !in_array($user->role_id, self::CHANGE_EMAIL_ROLES) ||
            $changeUser->role_id == User::ROLE_BUYER) {
            return false;
        }
        return true;
    }
}
