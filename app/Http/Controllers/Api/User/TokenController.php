<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\VerifyToken;
use Illuminate\Http\Response;

class TokenController extends Controller
{
    /**
     * @param VerifyToken $verifyToken
     * @return Response
     */
    public function verifyToken(VerifyToken $verifyToken): Response
    {
        $verifyToken->validated();

        return response()->noContent();
    }
}
