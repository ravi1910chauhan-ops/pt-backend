<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\Auth\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Auth\UserToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\PasswordReset;

class PasswordUserService
{
    public function changePassword(User $user, string $password): bool
    {
        $user->password = Hash::make($password);

        return $user->save();
    }

    /**
     * @param User $user
     * @param string $action
     * @return UserToken
     */
    public function generateToken(User $user, string $action): UserToken
    {
        return UserToken::query()->create(
            [
                'expires_at' => time() + config('api.expiresResetPasswordTimeLink'),
                'user_id' => $user->id,
                'action' => $action,
                'token' => base64_encode(hash('sha512', (Str::random(32)))),
            ]
        );
    }

    /**
     * @param User $user
     * @param string $password
     * @return bool
     */
    public function resetPassword(User $user, string $password): bool
    {
        DB::beginTransaction();

        $user->password = Hash::make($password);
        if ($user->status === User::STATUS_NEW) {
            $user->status = User::STATUS_ACTIVE;
            $user->save();
        }
        if (empty($user->email_verified_at)) {
            $user->email_verified_at = now();
        }
        $result = $user->save();
        event(new PasswordReset($user));
        Auth::guard()->login($user);

        UserToken::byUserPasswordToken($user)->delete();

        if ($result) {
            DB::commit();
        } else {
            DB::rollBack();
        }

        return $result;
    }
}
