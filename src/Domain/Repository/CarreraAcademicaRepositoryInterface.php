<?php

namespace App\Domain\Repository;

use App\Domain\Entity\CarreraAcademica;

interface CarreraAcademicaRepositoryInterface
{
    public function findById(int $id): ?CarreraAcademica;

    public function findAll(): array;
}
