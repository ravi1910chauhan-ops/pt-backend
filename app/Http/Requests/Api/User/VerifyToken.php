<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;
use App\Exceptions\MessagesList;
use App\Models\Auth\UserToken;
use Illuminate\Validation\Rule;

class VerifyToken extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     * @return array
     */
    public function rules(): array
    {
        $tokenActions = [
            UserToken::ACTION_CHANGE_EMAIL,
            UserToken::ACTION_EMAIL_VERIFICATION,
            UserToken::ACTION_VERIFICATION_CODE,
            UserToken::ACTION_CHANGE_PASSWORD,
            UserToken::ACTION_ACCOUNT_CREATION_VERIFICATION,
        ];

        return [
            'token' => ['required', 'string', Rule::exists('user_tokens', 'token')
                ->where('action', $this->input('action'))
            ],
            'action' => ['required', 'string', 'in:'.implode(',', $tokenActions)],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     * @return array
     */
    public function messages(): array
    {
        return [
            'token.exists' => MessagesList::LINK_NOT_AVAILABLE_ANYMORE,
        ];
    }
}
