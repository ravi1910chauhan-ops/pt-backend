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

class EmailCheck extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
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
            'email' => ['required', 'string', 'email', ConstantHelper::STRING_MAX_255, 'unique:users']
        ];
    }

    /**
     *  Filters to be applied to the input.
     *
     * @return array
     */
    public function filters(): array
    {
        return [
            'email' => 'trim'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     * @return array
     */
    public function messages(): array
    {
        return [
            'email.unique' => MessagesList::EMAIL_HAS_BEEN_ALREADY_TAKEN,
        ];
    }
}
