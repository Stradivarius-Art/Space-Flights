<?php

namespace App\Data\Auth;

use Spatie\LaravelData\Data;

class RegistrationResponseData extends Data
{
    public function __construct(
        public array $user,
        public int $code,
        public string $message
    ) {}

    public static function fromUser(array $data): self
    {
        return new self(
            user: $data,
            code: 201,
            message: 'Пользователь создан'
        );
    }
}
