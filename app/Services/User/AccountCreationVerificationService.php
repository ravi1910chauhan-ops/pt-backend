<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\User;

use App\Exceptions\GeneralException;
use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class AccountCreationVerificationService
{
    /**
     * @param User $user
     * @return UserToken
     * @throws GeneralException
     * @throws \Throwable
     */
    public function generateToken(User $user): UserToken
    {
        try {
            DB::beginTransaction();

            // Delete old user tokens
            UserToken::byAccountVerificationCode($user)->delete();

            $userToken = UserToken::query()->create(
                [
                    'expires_at' => time() + config('api.expiresTimeLink'),
                    'user_id' => $user->id,
                    'action' => UserToken::ACTION_ACCOUNT_CREATION_VERIFICATION,
                    'token' => Str::random(32),
                ]
            );
            if ($userToken) {
                DB::commit();

                return $userToken;
            }
        } catch (Exception $exception) {
            DB::rollBack();
            throw new GeneralException(
                __('exceptions.common.not_created', ['name' => 'Token']),
                $exception->getMessage()
            );
        }
    }
}
