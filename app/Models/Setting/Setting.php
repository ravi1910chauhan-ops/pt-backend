<?php

namespace App\Models\Setting;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Setting
 * @property int $id
 * @property string $key
 * @property string $value
 * @property int $created_at
 * @property int $updated_at
 */
class Setting extends Model
{
    use HasFactory, Filterable;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'id',
        'updated_at',
        'created_at',
    ];

    /**
     * @param string $key
     * @param string $value
     * @return void
     */
    public static function updateSetting(string $key, string $value): void
    {
        $model = self::where('key', $key)->first();
        if (!$model) {
            $model = new self;
        }
        $model->key = $key;
        $model->value = $value;
        $model->save();
    }
    
    /**
     * @param string $key
     * @return null|mixed
     */
    public static function getSetting(string $key)
    {
        $model = self::where('key', $key)->first();
        if ($model) {
            return (string)$model->value;
        }
        
        return null;
    }
}
