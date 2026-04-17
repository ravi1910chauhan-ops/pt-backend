<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Notifications\Api\Auth\VerificationCode;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Services\Sms\SmsService;
use App\Http\Requests\Api\User\SendVerificationCode;
use App\Models\Profile\UserProfile;

class VerificationService
{
    public const CODE_EXPIRE_TIME = 3600; //1 hour

    private SmsService $smsService;

    /**
     * @param SmsService $smsService
     */
    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }


    /**
     * @param User $user
     * @param string $method
     * @param string|null $phone
     * @return bool
     */
    public function sendCode(User $user, string $method, ?string $phone) : bool
    {
        if ($method === 'phone' && $phone != $user->profile->cell_phone) {
            return false;
        }

        return DB::transaction(function () use ($user, $method) {
            $result = true;

            UserToken::where('user_id', $user->id)->where('action', UserToken::ACTION_VERIFICATION_CODE)->delete();

            $code = new UserToken();
            $code->user_id = $user->id;
            $code->token = random_int(100000, 999999);
            $code->action = UserToken::ACTION_VERIFICATION_CODE;
            $code->expires_at = time() + self::CODE_EXPIRE_TIME;
            $code->data = $method === 'phone' ?
                UserToken::VERIFICATION_CODE_BY_PHONE : UserToken::VERIFICATION_CODE_BY_EMAIL;
            $code->save();

            if ($method === 'email') {
                $result = $this->sendVerificationCodeByEmail($user, $code);
            }

            if ($method === 'phone') {
                if (!$user->phone_verified_at) {
                    $user->phone_verification_requests += 1;
                    $user->save();
                }
                $result = $this->sendVerificationCodeByPhone($user, $code);
            }

            return $result;
        });
    }

    /**
     * @param User $user
     * @return bool
     */
    public function sendVerificationCode(User $user) : bool
    {
        return DB::transaction(function () use ($user) {
            UserToken::where('user_id', $user->id)
                ->where('action', UserToken::ACTION_PHONE_VERIFICATION_CODE)
                ->delete();

            $code = new UserToken();
            $code->user_id = $user->id;
            $code->token = random_int(100000, 999999);
            $code->action = UserToken::ACTION_PHONE_VERIFICATION_CODE;
            $code->expires_at = time() + self::CODE_EXPIRE_TIME;
            $code->save();

            return $this->sendVerificationCodeByPhone($user, $code);
        });
    }

    /**
     * @param User $user
     * @param string $code
     *
     * @return bool
     */
    public function verifyCode(User $user, string $code): bool
    {
        $result = false;
        $userToken = UserToken::byVerificationCode($user, $code)->first();

        if ($userToken) {
            if (!$user->phone_verified_at && $userToken->data == UserToken::VERIFICATION_CODE_BY_PHONE) {
                $user->phone_verified_at = now();
                $user->phone_verification_requests = 0;
                $user->save();
            }
            $userToken->delete();
            $result = true;
        }

        return $result;
    }

    /**
     * @param User $user
     * @param string $code
     * @return bool
     */
    public function verifyPhone(User $user, string $code): bool
    {
        $result = false;
        $userToken = UserToken::byPhoneVerificationCode($user, $code)->first();

        if ($userToken) {
            DB::beginTransaction();
            try {
                $userToken->delete();
                $user->phone_verified_at = now();
                $user->phone_verification_requests = 0;
                $user->save();
                $result = true;
            } catch (Exception $e) {
                DB::rollBack();
            }
            DB::commit();
        }

        return $result;
    }


    /**
     * @param User $user
     * @param UserToken $code
     * @return bool
     */
    private function sendVerificationCodeByEmail(User $user, UserToken $code) : bool
    {
        $user->notify(new VerificationCode($user, $code->token));

        return true;
    }

    /**
     * @param User $user
     * @param UserToken $code
     * @return bool
     */
    private function sendVerificationCodeByPhone(User $user, UserToken $code) : bool
    {
        try {
            $message = __('strings.sms.logged_with_new_device', ['value' => $code->token]);
            $this->smsService->sendMessage($message, $user->profile->cell_phone);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * @param SendVerificationCode $sendVerificationCode
     * @param string $method
     *
     * @return User|null
     */
    public function getVerificationUser(SendVerificationCode $sendVerificationCode, string $method): ?User
    {
        $user = null;
        switch ($method) {
            case SendVerificationCode::METHOD_EMAIL:
                $user = User::where('email', $sendVerificationCode->get('email'))
                    ->whereNotNull('email_verified_at')->first();
                break;
            case SendVerificationCode::METHOD_PHONE:
                $profile = UserProfile::where('cell_phone', $sendVerificationCode->get('phone'))->first();
                $user = $profile->user;
                break;
            default:
                break;
        }

        return $user;
    }
}
