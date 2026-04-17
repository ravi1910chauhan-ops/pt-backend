<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\PhoneCheck;
use App\Http\Requests\Api\User\VerifyPhone;
use App\Models\Auth\User;
use App\Services\Auth\VerificationService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class PhoneController extends Controller
{
    /**
     * @param PhoneCheck $request
     * @return Response
     */
    public function check(PhoneCheck $request): Response
    {
        return response("OK");
    }

    /**
     * @param VerificationService $verificationCodeService
     * @return Response
     */
    public function sendVerificationCode(VerificationService $verificationCodeService): Response
    {
        /** @var User $user */
        $user = Auth::user();
        if ($verificationCodeService->sendVerificationCode($user, $user->profile->cell_phone)) {
            return response("", 204);
        } else {
            return response(MessagesList::WRONG_PHONE_NUMBER, 422);
        }
    }

    /**
     * @param VerificationService $verificationCodeService
     * @param VerifyPhone $request
     * @return Application|ResponseFactory|Response
     */
    public function verifyPhone(VerificationService $verificationCodeService, VerifyPhone $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if ($verificationCodeService->verifyPhone($user, (string)$request->get('code'))) {
            return response("", 204);
        }

        return response(MessagesList::WRONG_VERIFICATION_CODE, 422);
    }
}
