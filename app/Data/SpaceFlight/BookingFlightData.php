<?php

namespace App\Data\SpaceFlight;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\Validation\Date;
use Spatie\LaravelData\Data;

class BookingFlightData extends Data
{
    public function __construct(
        #[MapOutputName('flight_number')]
        #[MapInputName('flight_number')]
        public string $flightNumber,

        public ?string $destination,

        #[MapOutputName('launch_date')]
        #[MapInputName('launch_date')]
        #[Date()]
        public ?string $launchDate,

        #[MapOutputName('seats_available')]
        #[MapInputName('seats_available')]
        public ?int $seatsAvailable
    ) {}
}