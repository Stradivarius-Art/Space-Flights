<?php

namespace App\Data\Auth;

use App\Models\User;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\Validation\Date;
use Spatie\LaravelData\Attributes\Validation\DateFormat;
use Spatie\LaravelData\Attributes\Validation\Email;
use Spatie\LaravelData\Attributes\Validation\Regex;
use Spatie\LaravelData\Attributes\Validation\Unique;
use Spatie\LaravelData\Data;

class AuthData extends Data
{
    public function __construct(
        #[MapInputName('first_name')]
        public string $firstName,

        #[MapInputName('last_name')]
        public string $lastName,

        public string $patronymic,

        #[Email()]
        #[Unique(User::class, 'email')]
        public string $email,

        #[Regex('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/')]
        public string $password,

        #[MapInputName('birth_date')]
        #[DateFormat('Y-m-d')]
        #[Date()]
        public $birthDate
    ) {}
}
