<?php

namespace App\Http\Requests\Api\Serial;

use App\Exceptions\MessagesList;
use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\SerialLength;
use App\Http\Rules\SerialNotUpc;
use Illuminate\Validation\Rule;

class SerialUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'serialCode' => [
                'required',
                'string',
                ConstantHelper::REGEX_DIGITS_AND_LATIN_AND_HYPHEN,
                new SerialLength($this->input('sku')),
                Rule::unique('serials', 'serial')->whereNot('serial', $this->serial->serial),
                new SerialNotUpc(),
            ],
            'sku' => ['required', 'string', 'exists:items,sku'],
        ];
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'serialCode.regex' => MessagesList::SERIAL_CODE_INVALID,
            'serialCode.unique' => 'Serial ' . $this->input('serialCode') . ' has already been taken.'
        ];
    }
}
