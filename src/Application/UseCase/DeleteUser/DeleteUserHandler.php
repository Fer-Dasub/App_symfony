<?php

namespace App\Application\UseCase\DeleteUser;

use App\Domain\Repository\UserRepositoryInterface;

class DeleteUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {
    }

    public function handle(DeleteUserCommand $command): bool
    {
        $user = $this->userRepository->findById($command->id);

        if (!$user) {
            throw new \DomainException('Usuario no encontrado.');
        }

        // Delete user
        $this->userRepository->delete($user);

        // Return true if the deleted user was the current user (needs logout)
        return $command->id === $command->currentUserId;
    }
}
