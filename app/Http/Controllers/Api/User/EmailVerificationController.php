<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\EmailCheck;
use App\Http\Requests\Api\User\EmailVerificationResend;
use App\Http\Requests\Api\User\EmailVerificationVerification;
use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Notifications\Api\User\EmailVerification;
use App\Notifications\Api\User\WelcomeEmail;
use App\Services\Auth\EmailVerificationService;
use App\Validators\ErrorList;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;
use PhpParser\Error;

class EmailVerificationController extends Controller
{
    /**
     * @var EmailVerificationService
     */
    protected $emailVerificationService;

    /**
     * UserController constructor.
     *
     * @param EmailVerificationService $emailVerificationService
     */
    public function __construct(EmailVerificationService $emailVerificationService)
    {
        $this->emailVerificationService = $emailVerificationService;
    }

    /**
     * @param EmailVerificationResend $request
     * @return Response
     * @throws GeneralException
     * @throws \Throwable
     */
    public function resend(EmailVerificationResend $request)
    {
        $user = User::byEmail($request->get('email'))
            ->emailNotVerified()
            ->first();

        $userToken = $this->emailVerificationService->generateToken($user);
        $user->notify(new EmailVerification($userToken->token));

        return response()->noContent();
    }

    /**
     * @param EmailVerificationVerification $request
     * @return Response
     */
    public function verification(EmailVerificationVerification $request)
    {
        $userToken = UserToken::notExpire()
            ->whereIn(
                'action',
                [
                    UserToken::ACTION_EMAIL_VERIFICATION,
                    UserToken::ACTION_ACCOUNT_CREATION_VERIFICATION
                ]
            )
            ->where(['token' => $request->get('token')])
            ->first();

        if (!$userToken) {
            return response(
                ErrorList::createError(ErrorList::LINK_NOT_AVAILABLE_ANYMORE, ['entity' => 'Token'], 'token'),
                422
            );
        }

        $user = $userToken->user;

        $this->emailVerificationService->verification($userToken);
        $user->notify(new WelcomeEmail());
        return response()->noContent();
    }

    /**
     * @param EmailCheck $request
     * @return Application|ResponseFactory|Response
     */
    public function check(EmailCheck $request): Response
    {
        return response("OK");
    }

    /**
     * @param EmailVerificationVerification $request
     * @return Response
     */
    public function verifyNew(EmailVerificationVerification $request)
    {
        $userToken = UserToken::byTokenAndAction($request->get('token'), UserToken::ACTION_CHANGE_EMAIL)
            ->notExpire()
            ->first();

        if (!$userToken) {
            return response(MessagesList::LINK_NOT_AVAILABLE_ANYMORE, 422);
        }

        $this->emailVerificationService->verifyNew($userToken);

        return response()->noContent();
    }
}
