<?php

namespace App\Models\Csv;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Csv
 * @property string $url
 * @package App\Models\Csv
 */
class Csv extends Model
{
    protected $dateFormat = 'U';

    protected $table = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'url'
    ];
}
