<?php

namespace App\Http\Requests\Api\ReturnTask;

use App\Exceptions\MessagesList;
use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\SerialNotUpc;

class ReturnTaskSerialCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'serial' => [
                'required',
                'string',
                'min:1',
                ConstantHelper::STRING_MAX_63,
                ConstantHelper::REGEX_DIGITS_AND_LATIN_AND_HYPHEN,
                new SerialNotUpc(),
            ],
        ];
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'serial.regex' => MessagesList::SERIAL_CODE_INVALID,
        ];
    }
}
