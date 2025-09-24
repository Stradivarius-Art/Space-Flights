<?php

namespace App\Http\Controllers\Api\LunarMission;

use App\Data\LunarMission\LunarMissionData;
use App\Http\Controllers\Controller;
use App\Models\LunarMission;
use App\Services\LunarMissions\LunarMissionService;
use Illuminate\Http\JsonResponse;

class LunarMissionController extends Controller
{
    public function __construct(
        public readonly LunarMissionService $service
    ) {}

    public function show(): JsonResponse
    {
        return $this->service->showMission();
    }

    public function store(LunarMissionData $data): mixed
    {
        return $this->service->createMission($data);
    }

    public function update(LunarMission $lunarMission, LunarMissionData $data): mixed
    {
        return $this->service
            ->setLunarMission($lunarMission)
            ->updateMission($data);
    }

    public function delete(LunarMission $lunarMission): JsonResponse
    {
        $lunarMission->delete();
        return response()->json([], 204);
    }
}