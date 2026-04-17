<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\ChangeEmail;
use App\Models\Auth\User;
use App\Notifications\Api\User\EmailChange;
use App\Notifications\Api\User\EmailChanged;
use App\Services\Auth\ChangeEmailService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class ChangeEmailController extends Controller
{
    /**
     * @param ChangeEmail $changeEmail
     * @return Response
     */
    public function changeEmail(ChangeEmail $changeEmail, ChangeEmailService $changeEmailService): Response
    {
        /** @var User $user */
        $user = Auth::user();
        $token = $changeEmailService->generateToken($user, $changeEmail->get('newEmail'));

        $changeEmailService->sendMessages($user, $token);
        return response()->noContent();
    }
}
