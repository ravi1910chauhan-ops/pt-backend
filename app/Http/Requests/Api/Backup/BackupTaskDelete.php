<?php

namespace App\Http\Requests\Api\Backup;

use App\Http\Requests\Api\FormRequest;
use Illuminate\Support\Facades\App;

class BackupTaskDelete extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id' => ['required', 'integer', App::runningUnitTests() ? 'exists:sqlite.backup_tasks,id' :
                'exists:meintanance.backup_tasks,id'],
        ];
    }
}
