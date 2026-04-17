<?php

namespace App\Http\Requests\Api\ReturnTask;

use App\Http\Requests\Api\FormRequest;
use Illuminate\Validation\Rule;
use App\Http\Rules\ReturnTaskStatus;

class ReturnTaskStatusBulk extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'ids' => [
                'required',
                'array',
                'filled',
                'bail',
                Rule::exists('return_tasks', 'id'),
                new ReturnTaskStatus,
            ],
        ];
    }
}
