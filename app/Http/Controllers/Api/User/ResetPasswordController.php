<?php

namespace App\Http\Controllers\Api\User;

use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\NewPassword;
use App\Http\Requests\Api\User\SetPassword;
use App\Models\Auth\User;
use App\Http\Requests\Api\User\RecoveryPassword;
use App\Notifications\Api\Auth\RecoveryPassword as RecoveryPasswordNotification;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Contracts\Auth\PasswordBroker;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use App\Services\Auth\PasswordUserService;
use Illuminate\Http\Response;
use App\Models\Auth\UserToken;
use App\Validators\ErrorList;
use App\Notifications\Api\User\PasswordSet;

class ResetPasswordController extends Controller
{
    public function recoveryPassword(RecoveryPassword $recoveryPassword, PasswordUserService $passwordService)
    {
        $user = User::query()->where('email', '=', $recoveryPassword->get('email'))->firstOrFail();

        if ($user->status == User::STATUS_BLOCKED) {
            return response(ErrorList::createError(ErrorList::ENTITY_BLOCKED, ['entity' => 'User']), 422);
        }

        /**
         * @var $user User
         */
        $token = $passwordService->generateToken(
            $user,
            UserToken::ACTION_CHANGE_PASSWORD
        );
        $user->notify(new RecoveryPasswordNotification($token->token));

        return response("", 204);
    }

    /**
     * Reset the given user's password.
     *
     * @param CanResetPassword $user
     * @param string $password
     * @return void
     */
    protected function resetPassword($user, $password)
    {
        $this->setUserPassword($user, $password);

        $user->save();

        event(new PasswordReset($user));

        $this->guard()->login($user);
    }

    /**
     * Set the user's password.
     *
     * @param CanResetPassword $user
     * @param string $password
     * @return void
     */
    protected function setUserPassword($user, $password)
    {
        $user->password = Hash::make($password);
    }

    /**
     * @param NewPassword $newPasswordRequest
     * @param PasswordUserService $passwordService
     * @return Response
     */
    public function newPassword(NewPassword $newPasswordRequest, PasswordUserService $passwordService): Response
    {
        $token = UserToken::query()->where('token', '=', $newPasswordRequest->get('resetToken'))->firstOrFail();
        $user = $token->user;
        $passwordService->resetPassword($user, $newPasswordRequest->get('password'));

        //send notification to user
        $user->notify(new PasswordSet());

        return response()->noContent();
    }

    /**
     * Get the broker to be used during password reset.
     *
     * @return PasswordBroker
     */
    public function broker()
    {
        return Password::broker();
    }

    /**
     * @param SetPassword $setPasswordRequest
     * @param PasswordUserService $passwordService
     * @return Response
     */
    public function setPassword(SetPassword $setPasswordRequest, PasswordUserService $passwordService): Response
    {
        $token = UserToken::byTokenAndAction(
            $setPasswordRequest->get('token'),
            UserToken::ACTION_ACCOUNT_CREATION_VERIFICATION
        )->first();
        if ($token) {
            $user = $token->user;
            $passwordService->resetPassword($user, $setPasswordRequest->get('password'));
        } else {
            throw new ModelNotFoundException(MessagesList::TOKEN_NOT_FOUND);
        }

        return response()->noContent();
    }

    /**
     * Get the guard to be used during password reset.
     *
     * @return StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }
}
