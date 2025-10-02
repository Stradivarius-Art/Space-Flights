<?php

namespace App\Contracts;

use Illuminate\Http\JsonResponse;
use App\Models\LunarMission;

interface LunarMissionInterface {
    public function showFlight(): JsonResponse;
    public function showMission(): JsonResponse;
    public function createMission(array $data): JsonResponse;
    public function updateMission(array $data): JsonResponse;
    public function setLunarMission(LunarMission $lunarMission): self;
}