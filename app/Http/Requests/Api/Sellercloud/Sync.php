<?php

namespace App\Http\Requests\Api\Sellercloud;

use App\Http\Requests\Api\FormRequest;
use App\Models\Synchronize\SynchronizeLog;

class Sync extends FormRequest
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
    public function rules()
    {
        return [
            'entityType' => ['required', 'integer', 'in:' . implode(',', SynchronizeLog::$entityTypes)],
        ];
    }
}
