<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Requests\Api\User;

use App\Exceptions\MessagesList;
use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;

class EmailVerificationVerification extends FormRequest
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
            'token' => ['required', 'string', ConstantHelper::STRING_MAX_255, 'exists:user_tokens'],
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
            'token' => 'trim',
        ];
    }

    /**
     * @return array
     */
    public function messages()
    {
        return [
            'token.exists' => MessagesList::LINK_NOT_AVAILABLE_ANYMORE
        ];
    }
}
