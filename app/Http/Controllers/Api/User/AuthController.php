<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\LoginUser;
use App\Http\Requests\Api\User\SendVerificationCode;
use App\Http\Requests\Api\User\VerifyCode;
use App\Models\Auth\User;
use App\Services\Auth\VerificationService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use App\Services\Auth\DeviceTokenService;
use App\Models\Auth\UserDeviceToken;
use Illuminate\Http\Response;
use App\Exceptions\MessagesList;
use Laravel\Passport\PersonalAccessTokenResult;
use App\Validators\ErrorList;
use App\Http\Requests\Api\User\LogoutUser;
use Illuminate\Support\Facades\Auth;
use App\Models\Profile\UserProfile;
use Illuminate\Support\Facades\DB;

/**
 * @SuppressWarnings(PHPMD)
 */
class AuthController extends Controller
{

    public function login(LoginUser $loginUser)
    {
        $response = null;
        DB::beginTransaction();

        $user = User::where('email', $loginUser->get('email'))->first();

        if (!$user instanceof User ||
            !Hash::check($loginUser->get('password'), $user->password)) {
            $response = response(ErrorList::createError(ErrorList::CREDENTIALS_INVALID), 422);
            if ($user) {
                \Sentry\captureMessage(MessagesList::WRONG_CREDENTIALS . ' (uid: '.$user->uid . ')');
            } else {
                \Sentry\captureMessage(MessagesList::WRONG_CREDENTIALS.' (email: '.$loginUser->get('email') . ')');
            }
        }
        if (!$response && $user->status == User::STATUS_BLOCKED) {
            $response = response(ErrorList::createError(ErrorList::ENTITY_BLOCKED, ['entity' => 'User']), 422);
        }
        if (!$response && is_null($user->email_verified_at)) {
            $response = response(ErrorList::createError(ErrorList::EMAIL_NOT_CONFIRMED), 422);
        }
        if ($response) {
            return $response;
        }

        $token = $user->createToken(User::LARAVEL_PASSPORT_CLIENT);
        $user->total_logins++;
        $user->time_offset = $loginUser->get('timeOffset') ?
                $loginUser->get('timeOffset') : $user->time_offset;

        $token && $user->save() ? DB::commit() : DB::rollBack();

        return response($this->loginResponse($user, $token), 201);
    }

    /**
     * @param SendVerificationCode $sendVerificationCode
     * @param VerificationService $verificationCodeService
     * @return Response
     */
    public function sendVerificationCode(
        SendVerificationCode $sendVerificationCode,
        VerificationService $verificationCodeService
    ): Response {
        $method = $sendVerificationCode->get('method');
        /** @var User $user */
        $user = $verificationCodeService->getVerificationUser($sendVerificationCode, $method);

        if ($method == 'phone'
            && !$user->phone_verified_at
            && $user->phone_verification_requests >= User::MAX_SIGN_IN_PHONE_VERIFICATION_ATTEMPTS) {
            return response(MessagesList::UNVERIFIED_PHONE_RATE_LIMIT, 429);
        }

        if ($verificationCodeService->sendCode(
            $user,
            $method,
            $sendVerificationCode->get('phone')
        )) {
            return response("", 204);
        } else {
            return response(MessagesList::WRONG_PHONE_NUMBER, 422);
        }
    }

    /**
     * @param VerifyCode $verifyCode
     * @param VerificationService $verificationCodeService
     * @param DeviceTokenService $deviceService
     * @return Response
     * @throws \App\Exceptions\GeneralException
     */
    public function verifyCode(
        VerifyCode $verifyCode,
        VerificationService $verificationCodeService,
        DeviceTokenService $deviceService
    ): Response {
        $user = User::where('email', $verifyCode->get('email'))->first();
        if (!$user) {
            $profile = UserProfile::where('cell_phone', $verifyCode->get('phone'))->first();
            $user = $profile->user;
        }

        if ($user && $verificationCodeService->verifyCode($user, $verifyCode->get('code'))) {
            $user->time_offset = $verifyCode->get('timeOffset') ?
                $verifyCode->get('timeOffset') : $user->time_offset;
            $user->save();
            $token = $user->createToken(User::LARAVEL_PASSPORT_CLIENT);
            $deviceService->generateToken($user);

            return response($this->loginResponse($user, $token), 201);
        }

        return response(MessagesList::WRONG_VERIFICATION_CODE, 422);
    }

    /**
     * @return Response
     */
    public function logout(LogoutUser $logoutUser): Response
    {
        $mode = $logoutUser->get('mode');

        switch ($mode) {
            case LogoutUser::MODE_SIGNOUT_DEVICE:
                UserDeviceToken::byDevice(auth()->user())->delete();
                Auth::user()->token()->revoke();
                break;
            case LogoutUser::MODE_SIGNOUT:
            default:
                Auth::user()->token()->revoke();
                break;
        }

        return response("", 204);
    }

    /**
     * @param User $user
     * @param PersonalAccessTokenResult $token
     * @return array
     */
    private function loginResponse(User $user, PersonalAccessTokenResult $token): array
    {
        $phone = $user->profile ? $user->profile->cell_phone : null;
        if (!UserDeviceToken::byDevice($user)->first()) {
            return [
                'token' => null,
                'expiredAt' => null,
                'phone' => $user->email_verified_at ? $phone : null,
            ];
        } else {
            return [
                'token' => $token->accessToken,
                'expiredAt' => Carbon::createFromTimeString($token->token['expires_at'])->unix(),
                'phone' => $user->phone_verified_at && $user->email_verified_at ? $phone : null,
                'roleId' => $user->role_id
            ];
        }
    }
}
