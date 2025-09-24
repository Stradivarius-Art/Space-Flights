<?php

namespace App\Data\LunarMission;

use App\Models\LunarMission;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\Validation\Date;
use Spatie\LaravelData\DataCollection;

class LunarMissionResponseData extends Data
{
    public function __construct(
        public string $type,
        public string $name,

        #[MapInputName('launch_date')]
        #[MapOutputName('launch_date')]
        #[Date()]
        public string $launchDate,

        #[MapInputName('landing_date')]
        #[MapOutputName('landing_date')]
        #[Date()]
        public ?string $landingDate,

        /** @var DataCollection<CrewMemberData> */
        public DataCollection $crew,

        #[MapInputName('landing_site_name')]
        #[MapOutputName('landing_site')]
        public ?string $landingSiteName,
    ) {}

    public static function fromModel(LunarMission $mission): self
    {
        return new self(
            type: 'Миссия',
            name: $mission->name,
            launchDate: $mission->launch_date,
            landingDate: $mission->landing_date,
            crew: new DataCollection(CrewMemberData::class, $mission->crew->map(fn($cm) => new CrewMemberData(
                name: $cm->name,
                role: $cm->role
            ))),
            landingSiteName: $mission->landing_site_name
        );
    }
}