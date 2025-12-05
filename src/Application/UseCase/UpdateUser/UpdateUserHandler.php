<?php

namespace App\Application\UseCase\UpdateUser;

use App\Domain\Entity\User;
use App\Domain\Repository\UserRepositoryInterface;

class UpdateUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {
    }

    public function handle(UpdateUserCommand $command): User
    {
        $user = $this->userRepository->findById($command->id);

        if (!$user) {
            throw new \DomainException('Usuario no encontrado.');
        }

        // Update user data
        $user->setNombre($command->nombre);
        $user->setEmail($command->email);

        // Save changes
        $this->userRepository->save($user);

        return $user;
    }
}
