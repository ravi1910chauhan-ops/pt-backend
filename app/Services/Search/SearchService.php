<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Search;

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class SearchService
 * @package App\Services\Search
 */
class SearchService
{
    /**
     * @param string $searchWord
     * @return Builder
     */
    public function search(string $searchWord): Builder
    {
        $query = $this->prepareViewQuery();
        return $this->searchQuery($query, $searchWord)->orderByDesc('created');
    }

    /**
     * @param Builder $query
     * @param string $searchWord
     * @return Builder
     */
    private function searchQuery(Builder $query, string $searchWord): Builder
    {
        /** @var User $user */
        $user = Auth::user();

        return $query
            ->where(function ($q) use ($searchWord) {
                $q->where('id', 'like', '%' . $searchWord . '%')
                    ->whereIn('entity', ['receipt', 'invoice'])
                    ->orWhere('uid', 'like', '%' . $searchWord . '%')
                    ->orWhere('first_name', 'like', '%' . $searchWord . '%')
                    ->orWhere('last_name', 'like', '%' . $searchWord . '%')
                    ->orWhere(ConstantHelper::getFullNameQuery(), 'like', '%' . $searchWord . '%')
                    ->orWhere('business_name', 'like', '%' . $searchWord . '%')
                    ->orWhere('email', 'like', '%' . $searchWord . '%')
                    ->orWhere('sku', 'like', '%' . $searchWord . '%')
                    ->orWhere('upc', 'like', '%' . $searchWord . '%')
                    ->orWhere('tracking_number', 'like', '%' . $searchWord . '%');
            })
            ->where(function ($q) use ($user) {
                if ($user->isBuyer()) {
                    $q->where('buyer_id', $user->id)
                    ->whereIn('entity', ['trackingNumber', 'receipt']);
                }
            });
    }

    /**
     * @return Builder
     */
    private function prepareViewQuery(): Builder
    {
        return DB::table('search_views');
    }
}
