<?php
namespace App\Http\Requests\Api\Backup;

use App\Http\Requests\Api\FormRequest;

class BackupTaskCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'createdBy' => ['nullable', 'integer'],
        ];
    }
}
