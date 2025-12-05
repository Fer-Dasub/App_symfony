<?php

namespace App\Application\UseCase\UpdateUser;

class UpdateUserCommand
{
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly string $email,
        public readonly int $currentUserId
    ) {
    }
}
