<?php

namespace App\Http\Requests\Api\ReturnTask;

use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\CanChangeReturnTaskStatus;
use App\Models\ReturnTask\ReturnTask;

class ReturnTaskChange extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $statuses = ReturnTask::STATUSES;
        return [
            'status' => [
                'bail',
                'integer',
                'in:' . implode(',', $statuses),
                new CanChangeReturnTaskStatus($this->returnTask),
            ],
        ];
    }
}
