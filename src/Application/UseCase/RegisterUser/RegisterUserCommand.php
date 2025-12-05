<?php

namespace App\Application\UseCase\RegisterUser;

class RegisterUserCommand
{
    public function __construct(
        public readonly string $nombre,
        public readonly string $email,
        public readonly string $password,
        public readonly int $carreraId
    ) {
    }
}
