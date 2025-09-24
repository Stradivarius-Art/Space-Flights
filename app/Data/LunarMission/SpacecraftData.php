<?php

namespace App\Data\LunarMission;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class SpacecraftData extends Data
{
    public function __construct(
        #[MapInputName('command_module')]
        public string $commandModule,

        #[MapInputName('lunar_module')]
        public string $lunarModule,

        /** @var CrewMemberData[] */
        public array $crew
    ) {}
}