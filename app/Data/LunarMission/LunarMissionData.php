<?php

namespace App\Data\LunarMission;

use Spatie\LaravelData\Data;

class LunarMissionData extends Data
{
    public function __construct(
        public MissionData $mission
    ) {}
}