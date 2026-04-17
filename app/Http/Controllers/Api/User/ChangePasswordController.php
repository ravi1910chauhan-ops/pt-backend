<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\ChangeUserPassword;
use App\Models\Auth\User;
use App\Notifications\Api\User\PasswordSet;
use App\Services\Auth\PasswordUserService;
use App\Http\Requests\Api\User\ChangePassword;
use App\Validators\ErrorList;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    /**
     * @var PasswordUserService
     */
    protected $passwordUserService;

    /**
     * ChangePasswordController constructor.
     *
     * @param PasswordUserService $passwordUserService
     */
    public function __construct(PasswordUserService $passwordUserService)
    {
        $this->passwordUserService = $passwordUserService;
    }

    /**
     * @param ChangePassword $changePassword
     * @return Response
     */
    public function changePassword(ChangePassword $changePassword): Response
    {
        /** @var User $user */
        $user = Auth::user();

        if (Hash::check($changePassword->get('password'), $user->getAuthPassword())) {
            $this->passwordUserService->changePassword($user, $changePassword->get('newPassword'));
        } else {
            return response(
                ErrorList::createError(ErrorList::ENTITY_IS_WRONG, ['entity' => 'Current password'], 'password'),
                422
            );
        }

        $user->notify(new PasswordSet());
        foreach ($user->tokens()->get() as $token) {
            if ($token->id !== $user->token()->id) {
                $token->revoke();
            }
        }
        return response()->noContent();
    }

    /**
     * @param User $user
     * @param ChangeUserPassword $changeUserPassword
     * @return Response
     */
    public function changeUserPassword(User $user, ChangeUserPassword $changeUserPassword): Response
    {
        $this->passwordUserService->changePassword($user, $changeUserPassword->get('newPassword'));

        foreach ($user->tokens()->get() as $token) {
            $token->revoke();
        }
        return response()->noContent();
    }
}
