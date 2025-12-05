<?php

namespace App\Application\UseCase\DeleteUser;

class DeleteUserCommand
{
    public function __construct(
        public readonly int $id,
        public readonly int $currentUserId
    ) {
    }
}
