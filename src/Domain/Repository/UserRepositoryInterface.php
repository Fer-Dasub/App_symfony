<?php

namespace App\Domain\Repository;

use App\Domain\Entity\User;

interface UserRepositoryInterface
{
    public function findAll(): array;

    public function findById(int $id): ?User;

    public function findByEmail(string $email): ?User;

    public function findByCarrera(int $carreraId, ?int $excludeUserId = null): array;

    public function save(User $user): void;

    public function delete(User $user): void;

    public function emailExists(string $email): bool;
}
