<?php

namespace App\Models\Role;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Role
 *
 * @property int $id
 * @property string $group
 * @property string $name
 * @property string $action
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @package App\Models\Role
 */
class Route extends Model
{
    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'group',
        'name',
        'action',
    ];
}
