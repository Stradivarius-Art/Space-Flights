<?php

namespace App\Data\LunarMission;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\Validation\Date;
use Spatie\LaravelData\Data;

class LaunchDetailsData extends Data
{
    public function __construct(
        #[MapInputName('launch_date')]
        #[Date()]
        public string $launchDate,
        public LaunchSiteData $launch_site
    ) {}
}