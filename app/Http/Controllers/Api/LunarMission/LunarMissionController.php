<?php

namespace App\Http\Controllers\Api\LunarMission;

use App\Http\Controllers\Controller;
use App\Http\Requests\LunarMission\LunarMissionRequest;
use App\Models\LunarMission;
use Illuminate\Http\JsonResponse;
use App\Contracts\LunarMissionInterface;

class LunarMissionController extends Controller
{
    public function __construct(
        public readonly LunarMissionInterface $service
    ) {}

    public function showFlight(): JsonResponse
    {
        return $this->service->showFlight();
    }

    public function show(): JsonResponse
    {
        return $this->service->showMission();
    }

    public function store(LunarMissionRequest $request): mixed
    {
        return $this->service->createMission($request->getMissionData());
    }

    public function update(LunarMission $lunarMission, LunarMissionRequest $request): mixed
    {
        return $this->service
            ->setLunarMission($lunarMission)
            ->updateMission($request->getMissionData());
    }

    public function delete(LunarMission $lunarMission): JsonResponse
    {
        $lunarMission->delete();
        return response()->json([], 204);
    }
}
