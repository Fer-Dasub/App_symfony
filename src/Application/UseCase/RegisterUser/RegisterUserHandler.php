<?php

namespace App\Application\UseCase\RegisterUser;

use App\Domain\Entity\User;
use App\Domain\Repository\CarreraAcademicaRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegisterUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private CarreraAcademicaRepositoryInterface $carreraRepository,
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function handle(RegisterUserCommand $command): User
    {
        // Check if email already exists
        if ($this->userRepository->emailExists($command->email)) {
            throw new \DomainException('El correo electrónico ya está registrado. Por favor, utiliza otro.');
        }

        // Find carrera
        $carrera = $this->carreraRepository->findById($command->carreraId);
        if (!$carrera) {
            throw new \DomainException('La carrera seleccionada no existe.');
        }

        // Create user
        $user = new User($command->nombre, $command->email, '');

        // Hash password
        $hashedPassword = $this->passwordHasher->hashPassword($user, $command->password);
        $user->setPassword($hashedPassword);

        // Set carrera
        $user->setCarreraAcademica($carrera);

        // Save user
        $this->userRepository->save($user);

        return $user;
    }
}
