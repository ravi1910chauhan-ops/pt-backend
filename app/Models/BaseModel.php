<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{

    protected $mapFields = [
    ];
    
    /**
     * @param string $value
     * @return string
     */
    public function mapField(string $value): string
    {
        if (isset($this->mapFields[$value])) {
            return $this->mapFields[$value];
        }
        return $value;
    }
}
