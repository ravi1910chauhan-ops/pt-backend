<?php

namespace App\Http\Controllers\Api\Search;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Search\GeneralSearch;
use App\Http\Resources\Api\Search\SearchResource;
use App\Services\Search\SearchService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SearchController extends Controller
{
    /**
     * @param GeneralSearch $request
     * @param SearchService $service
     * @return AnonymousResourceCollection
     */
    public function search(GeneralSearch $request, SearchService $service): AnonymousResourceCollection
    {
        $query = $service->search($request->get('search'));
        return SearchResource::collection($query->paginate($request->getPerPage()));
    }
}
