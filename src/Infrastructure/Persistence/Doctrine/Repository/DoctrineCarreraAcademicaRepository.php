<?php

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\CarreraAcademica;
use App\Domain\Repository\CarreraAcademicaRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;

class DoctrineCarreraAcademicaRepository implements CarreraAcademicaRepositoryInterface
{
    private EntityManagerInterface $entityManager;
    private EntityRepository $repository;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
        $this->repository = $entityManager->getRepository(CarreraAcademica::class);
    }

    public function findById(int $id): ?CarreraAcademica
    {
        return $this->repository->find($id);
    }

    public function findAll(): array
    {
        return $this->repository->findAll();
    }
}
