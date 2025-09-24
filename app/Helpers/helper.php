<?php

use App\Data\LunarMission\LunarMissionResponseData;
use App\Models\CrewMember;
use App\Models\LunarMission;
use Laravel\Scout\Searchable;
use Illuminate\Http\JsonResponse;


function gettingSingleSearchEntity(array $models, int $perPage, string $query, int $page): JsonResponse
{
    $results = collect();

    foreach ($models as $model) {
        if (! in_array(Searchable::class, class_uses_recursive($model))) {
            continue;
        }
        $modelResults = $model::search($query)->get();

        if ($model === LunarMission::class) {
            $modelResults->load('crew');
        } elseif ($model === CrewMember::class) {
            $modelResults->load('lunarMission');
        }

        $results = $results->merge($modelResults);
    }

    $currentPageResults = $results->slice(($page - 1) * $perPage, $perPage)->values();

    $formattedResults = $currentPageResults->map(function ($item) {
        if ($item instanceof LunarMission) {
            return LunarMissionResponseData::fromModel($item);
        }

        if ($item instanceof CrewMember) {
            return [
                'name' => $item->name,
                'role' => $item->role
            ];
        }

        return null;
    })->filter();

    if ($formattedResults->isEmpty()) {
        return response()->json(['message' => "Результаты не найдены по данному поисковому запросу: $query"], 404);
    }

    return response()->json([
        'data' => $formattedResults
    ]);
}