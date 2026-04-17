<?php

namespace App\Http\Requests\Api\File;

use App\Http\Requests\Api\FormRequest;

class FileDelete extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:files,id'],
        ];
    }
}
