<?php

namespace App\Data\Search;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Regex;

class SearchData extends Data
{
    public function __construct(
        #[Regex('/^(?!-)[^0-9]+$/')]
        public ?string $searchTerm,

        #[Min(1)]
        public ?int $page = 1,

        #[Min(1), Max(100)]
        public ?int $perPage = 5
    ) {}
}