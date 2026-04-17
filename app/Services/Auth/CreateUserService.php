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
use Illuminate\Support\Str;
use App\Models\Profile\UserProfile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting\Setting;

/**
 * Class CreateUserService
 * @package App\Services\Auth
 */
class CreateUserService
{
    public const MIN_STEP = 1000;
    public const MAX_NUMBER = 99999;
    public const OVER_MAX_NUMBER = 9999999999;
    /**
     * @param $data
     * @return User
     * @throws GeneralException
     */
    public function create($data): User
    {
        DB::beginTransaction();
        $user = User::query()->create(
            [
                'email' => $data['email'],
                'role_id' => isset($data['role_id']) ? $data['role_id'] : null,
                'status' => isset($data['status']) ? $data['status'] : User::STATUS_NEW,
                'password' => Hash::make($data['password']),
                'created_by' => User::CREATED_BY_ADMIN,
                'phone_verified_at' => now(),
            ]
        );
        if ($user) {
            DB::commit();

            return $user;
        }
        DB::rollBack();
        throw new GeneralException(__('exceptions.backend.access.users.create_error'));
    }

    /**
     * @param array $data
     * @return User
     * @throws GeneralException
     */
    public function createUser(array $data): User
    {
        DB::beginTransaction();
        $currentUser = Auth::user();
        $user = User::query()->create(
            [
                'email' => $data['email'],
                'password' => Hash::make(Str::random()),
                'role_id' => $data['role'],
                'uid' => $this->generateUniqId(),
                'created_by' => User::CREATED_BY_ADMIN,
                'created_by_uid' => $currentUser ? $currentUser->uid : null,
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
                'cell_phone' => Arr::get($data, 'cellPhone'),
                'work_phone' => Arr::get($data, 'workPhone'),
                'city' => $data['city'],
                'state' => Arr::get($data, 'state'),
                'zip' => $data['zip'],
                'wholesaler' => isset($data['wholesaler']) ? (bool)$data['wholesaler'] : false,
                'notifications_receiving' => isset($data['notificationsReceiving']) ?
                (bool)$data['notificationsReceiving'] : true,
            ]
        );

        if ($user && $profile) {
            DB::commit();

            return $user;
        }
        DB::rollBack();
        throw new GeneralException(__('exceptions.backend.access.users.create_error'));
    }
    
    /**
     * @param int $userMinUid
     * @param int $userMaxUid
     * @return array
     */
    private function findEmptyIdsRange(int $userMinUid, int $userMaxUid): array
    {
        $emptyIds = [];
        $users = User::whereBetween('uid', [$userMinUid, $userMaxUid])
            ->orderBy('uid', 'asc')->pluck('uid')->toArray();
        $value = (int)$userMinUid;

        for ($i = (int)$userMinUid; $i <= (int)$userMaxUid; $i++) {
            if (array_search($value, $users) === false) {
                $emptyIds[] = $value;
            }
            $value++;
        }
        
        return $emptyIds;
    }
    
    /**
     * @param int $userMinUid
     * @return array
     */
    private function getEmptyUidsRange(int $userMinUid): array
    {
        $emptyIds = [];
        $userMaxUid =  $userMinUid + self::MIN_STEP + 1;
        if ($userMinUid && $userMaxUid) {
            $emptyIds = $this->findEmptyIdsRange((int)$userMinUid, (int)$userMaxUid);
        }

        return $emptyIds;
    }

    /**
     * @return int
     */
    public function generateUniqId(): ?int
    {
        $nextUid = null;
        $uidMinValue = Setting::getSetting('uidMinValue');

        if ($uidMinValue) {
            $uidAvailableRange = $this->getEmptyUidsRange((int)$uidMinValue);
            if (count($uidAvailableRange)) {
                $nextUid = min($uidAvailableRange);
            }
            
            Setting::updateSetting('uidMinValue', (string)$nextUid);
            return $nextUid;
        }

        return null;
    }

    /**
     * @param int $number
     * @return bool|null
     */
    public function uidExists(int $number):? User
    {
        return User::where('uid', $number)->first();
    }
}
