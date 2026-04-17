<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\CreateUser;
use App\Http\Requests\Api\User\RegisterUser;
use App\Http\Resources\Api\User\UserProfileResource;
use App\Notifications\Api\User\AccountCreationVerification;
use App\Notifications\Api\User\EmailVerification;
use App\Services\Auth\CreateUserService;
use App\Services\Auth\RegisterUserService;
use App\Services\User\AccountCreationVerificationService;
use App\Services\User\RegistrationEmailVerificationService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

class RegisterController extends Controller
{
    /**
     * @var CreateUserService
     */
    protected $createUserService;

    /**
     * RegisterController constructor.
     *
     * @param CreateUserService $createUserService
     */

    public function __construct(CreateUserService $createUserService)
    {
        $this->createUserService = $createUserService;
    }

    /**
     * @param CreateUserService $createUserService
     * @param AccountCreationVerificationService $accountCreationVerificationService
     * @param CreateUser $createUser
     * @return JsonResource
     */
    public function createUser(
        CreateUserService $createUserService,
        AccountCreationVerificationService $accountCreationVerificationService,
        CreateUser $createUser
    ): JsonResource {
        $user = $this->createUserService->createUser($createUser->all());
        $userToken = $accountCreationVerificationService->generateToken($user);
        $user->notify(new AccountCreationVerification($userToken->token));

        return new UserProfileResource($user);
    }

    /**
     * @param RegisterUserService $registerUserService
     * @param RegisterUser $registerUser
     * @param RegistrationEmailVerificationService $registrationEmailVerificationService
     * @return Response
     */
    public function register(
        RegisterUserService $registerUserService,
        RegisterUser $registerUser,
        RegistrationEmailVerificationService $registrationEmailVerificationService
    ): Response {
        if (!config('app.signupAllowed')) {
            abort(403, 'Registration is forbidden.');
        }
        $user = $registerUserService->registerUser($registerUser->all());
        $registerToken = $registrationEmailVerificationService->generateToken($user);
        $user->notify(new EmailVerification($registerToken->token));
        return response("Created", 204);
    }
}
