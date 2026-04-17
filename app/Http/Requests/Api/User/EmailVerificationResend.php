<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Requests\Api\User;

use App\Exceptions\MessagesList;
use App\Http\Requests\Api\FormRequest;
use Illuminate\Validation\Rule;
use App\Helpers\ConstantHelper;

class EmailVerificationResend extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required', 'string', 'email', ConstantHelper::STRING_MAX_255,
                'email_exists', Rule::exists('users', 'email')->whereNull('email_verified_at')
            ],
        ];
    }

    /**
     *  Filters to be applied to the input.
     *
     * @return array
     */
    public function filters()
    {
        return [
            'email' => 'trim',
        ];
    }

    public function messages()
    {
        return [
            'email.email_exists' => MessagesList::EMAIL_IS_INVALID,
            'email.exists' => MessagesList::EMAIL_HAS_BEEN_ALREADY_VERIFIED
        ];
    }
}
