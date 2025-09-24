<?php

namespace App\Http\Controllers\Api\Search;

use App\Action\SearchAction;
use App\Data\Search\SearchData;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class SearchController extends Controller
{
    public function search(SearchData $data, SearchAction $action): JsonResponse
    {
        $dataArray = [
            'searchTerm' => $data->searchTerm,
            'page' => $data->page,
            'perPage' => $data->perPage,
        ];

        return $action($dataArray);
    }
}