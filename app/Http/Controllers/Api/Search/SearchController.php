<?php

namespace App\Http\Controllers\Api\Search;

use App\Action\SearchAction;
use App\Data\Search\SearchData;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Search\SearchRequest;
use App\Contracts\SearchInterface;

class SearchController extends Controller
{
    public function search(SearchRequest $request, SearchInterface $action): JsonResponse
    {
        $dataArray = [
            'query' => $request->input('query'),
            'page' => $request->input('page'),
            'perPage' => $request->input('perPage'),
        ];

        return $action($dataArray);
    }
}