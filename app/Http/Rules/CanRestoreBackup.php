<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use Illuminate\Support\Facades\DB;
use App\Models\Backup\BackupTask;

/**
 * Class CanRestoreBackup
 *
 * @package App\Http\Rules
 */
class CanRestoreBackup implements ValidationCodeRule
{
    private $name;
    
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $version = (int)DB::table('migrations')
            ->orderBy('id', 'desc')->pluck('id')->first();
        $item = BackupTask::where('id', $value)->first();
        if (!$item) {
            return false;
        }
        $this->name = $item->getName();

        return $version == $item->db_migrations;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.can_restore_backup', ['value' => $this->name]);
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.can_restore_backup';
    }
}
