<?php

namespace App\Data\LunarMission;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\Date;

class LandingDetailsData extends Data
{
    public function __construct(
        #[MapInputName('landing_date')]
        #[Date()]
        public string $landingDate,
        public LandingSiteData $landing_site
    ) {}
}