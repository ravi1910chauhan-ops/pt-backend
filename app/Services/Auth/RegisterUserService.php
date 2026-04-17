<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Auth;

use App\Exceptions\GeneralException;
use App\Models\Auth\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Profile\UserProfile;
use Illuminate\Support\Arr;

/**
 * Class RegisterUserService
 * @package App\Services\Auth
 */
class RegisterUserService
{
    /**
     * @param array $data
     * @return User
     * @throws GeneralException
     */
    public function registerUser(array $data): User
    {
        DB::beginTransaction();
        $uid = (new CreateUserService)->generateUniqId();
        $user = User::query()->create(
            [
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role_id' => User::ROLE_BUYER,
                'uid' => $uid,
                'created_by' => User::CREATED_BY_USER,
                'created_by_uid' => $uid,
            ]
        );

        $profile = UserProfile::query()->create(
            [
                'user_id' => $user ? $user->id : null,
                'first_name' => $data['firstName'],
                'last_name' => $data['lastName'],
                'business_name' => Arr::get($data, 'businessName'),
                'address' => $data['address'],
                'apt' => Arr::get($data, 'apt'),
                'country' => Arr::get($data, 'country'),
                'city' => $data['city'],
                'state' => Arr::get($data, 'state'),
                'zip' => $data['zip'],
                'cell_phone' => Arr::get($data, 'cellPhone'),
                'work_phone' => Arr::get($data, 'workPhone'),
                'referral_source' => $data['referralSource'],
                'reason_for_join' => Arr::get($data, 'reasonForJoin', User::JOIN_REASON_CREDIT_POINTS),
            ]
        );

        if ($user && $profile) {
            DB::commit();
            return $user;
        }
        DB::rollBack();
        throw new GeneralException(__('exceptions.backend.access.users.create_error'));
    }
}
