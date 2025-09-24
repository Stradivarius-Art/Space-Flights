<?php

namespace App\Data\LunarMission;

use Spatie\LaravelData\Data;

class LocationData extends Data
{
    public function __construct(
        public float $latitude,
        public float $longitude
    ) {}
}