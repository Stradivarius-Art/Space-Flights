<?php

namespace App\Action;

use App\Models\CrewMember;
use App\Models\LunarMission;
use Illuminate\Http\JsonResponse;
use App\Contracts\SearchInterface;

class SearchAction implements SearchInterface
{
    public function __invoke(array $data): JsonResponse
    {
        $perPage = $data['perPage'] ?? 5;
        $query = $data['query'] ?? '';
        $page = $data['page'] ?? 1;

        $models = [
            LunarMission::class,
            CrewMember::class
        ];

        return gettingSingleSearchEntity($models, $perPage, $query, $page);
    }
}