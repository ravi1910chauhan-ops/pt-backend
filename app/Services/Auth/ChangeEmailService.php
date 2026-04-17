<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Notifications\Api\User\EmailChange;
use App\Notifications\Api\User\EmailChanged;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

/**
 * Class ChangeEmailService
 * @package App\Services\Auth
 */
class ChangeEmailService
{
    public const CODE_EXPIRE_TIME = 3600 * 24 * 365; //1 year

    public function generateToken(User $user, string $newEmail): UserToken
    {
        $token = new UserToken();
        $token->user_id = $user->id;
        $token->token = Str::random(32);
        $token->data = $newEmail;
        $token->action = UserToken::ACTION_CHANGE_EMAIL;
        $token->expires_at = time() + self::CODE_EXPIRE_TIME;
        $token->save();

        return $token;
    }

    public function sendMessages(User $user, UserToken $token)
    {
        $user->notify(new EmailChanged($token->data));
        Notification::route('mail', $token->data)->notify(new EmailChange($token->token, $user->fullName()));
    }
}
