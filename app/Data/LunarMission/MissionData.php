<?php

namespace App\Data\LunarMission;

use Spatie\LaravelData\Data;

class MissionData extends Data
{
    public function __construct(
        public string $name,
        public LaunchDetailsData $launch_details,
        public LandingDetailsData $landing_details,
        public SpacecraftData $spacecraft
    ) {}
}