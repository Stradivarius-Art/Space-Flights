<?php

namespace App\Action;

use App\Models\CrewMember;
use App\Models\LunarMission;
use Illuminate\Http\JsonResponse;

class SearchAction
{
    public function __invoke(array $data): JsonResponse
    {
        $perPage = $data['perPage'] ?? 5;
        $query = $data['searchTerm'] ?? '';
        $page = $data['page'] ?? 1;

        $models = [
            LunarMission::class,
            CrewMember::class
        ];

        return gettingSingleSearchEntity($models, $perPage, $query, $page);
    }
}