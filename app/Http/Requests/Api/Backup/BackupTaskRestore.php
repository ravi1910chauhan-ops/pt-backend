<?php

namespace App\Http\Requests\Api\Backup;

use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\CanRestoreBackup;
use Illuminate\Support\Facades\App;

class BackupTaskRestore extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', App::runningUnitTests() ? 'exists:backup_tasks,id' :
                'exists:meintanance.backup_tasks,id', new CanRestoreBackup()],
        ];
    }
}
