<?php

namespace App\Data\LunarMission;

use Spatie\LaravelData\Data;

class LaunchSiteData extends Data
{
    public function __construct(
        public string $name,
        public LocationData $location
    ) {}
}