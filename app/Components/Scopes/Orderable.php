<?php

namespace App\Components\Scopes;

use Illuminate\Database\Eloquent\Builder;

trait Orderable
{
    /**
     */
    public function scopeByOrder(
        Builder $query,
        string  $defaultOrder,
        ?string $value,
        ?string $fieldName,
        string  $defaultOrderDirection = 'desc'
    ): Builder {
        return $fieldName && $value ? $query->orderBy($fieldName, $value) :
            $query->orderBy($defaultOrder, $defaultOrderDirection);
    }
}
