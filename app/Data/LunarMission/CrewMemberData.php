<?php

namespace App\Data\LunarMission;

use Spatie\LaravelData\Data;

class CrewMemberData extends Data
{
    public function __construct(
        public string $name,
        public string $role
    ) {}
}