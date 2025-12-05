<?php

namespace App\Domain\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'carreras_academicas')]
class CarreraAcademica
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 25)]
    private string $nombre;

    #[ORM\Column(type: 'integer', name: 'numCreditos')]
    private int $numCreditos;

    #[ORM\Column(type: 'integer', name: 'numAsignaturas')]
    private int $numAsignaturas;

    #[ORM\Column(type: 'integer', name: 'numSemestres')]
    private int $numSemestres;

    #[ORM\Column(type: 'string', length: 25, name: 'nivelFormacion')]
    private string $nivelFormacion;

    #[ORM\Column(type: 'string', length: 25)]
    private string $titulo;

    #[ORM\Column(type: 'float', name: 'valorsemestre')]
    private float $valorSemestre;

    #[ORM\Column(type: 'string', length: 25)]
    private string $universidad;

    #[ORM\Column(type: 'boolean', name: 'esAcreditada')]
    private bool $esAcreditada;

    #[ORM\Column(type: 'string', length: 25)]
    private string $perfiles;

    #[ORM\Column(type: 'string', length: 25, name: 'areaConocmiento')]
    private string $areaConocimiento;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): self
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getNumCreditos(): int
    {
        return $this->numCreditos;
    }

    public function setNumCreditos(int $numCreditos): self
    {
        $this->numCreditos = $numCreditos;
        return $this;
    }

    public function getNumAsignaturas(): int
    {
        return $this->numAsignaturas;
    }

    public function setNumAsignaturas(int $numAsignaturas): self
    {
        $this->numAsignaturas = $numAsignaturas;
        return $this;
    }

    public function getNumSemestres(): int
    {
        return $this->numSemestres;
    }

    public function setNumSemestres(int $numSemestres): self
    {
        $this->numSemestres = $numSemestres;
        return $this;
    }

    public function getNivelFormacion(): string
    {
        return $this->nivelFormacion;
    }

    public function setNivelFormacion(string $nivelFormacion): self
    {
        $this->nivelFormacion = $nivelFormacion;
        return $this;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): self
    {
        $this->titulo = $titulo;
        return $this;
    }

    public function getValorSemestre(): float
    {
        return $this->valorSemestre;
    }

    public function setValorSemestre(float $valorSemestre): self
    {
        $this->valorSemestre = $valorSemestre;
        return $this;
    }

    public function getUniversidad(): string
    {
        return $this->universidad;
    }

    public function setUniversidad(string $universidad): self
    {
        $this->universidad = $universidad;
        return $this;
    }

    public function isEsAcreditada(): bool
    {
        return $this->esAcreditada;
    }

    public function setEsAcreditada(bool $esAcreditada): self
    {
        $this->esAcreditada = $esAcreditada;
        return $this;
    }

    public function getPerfiles(): string
    {
        return $this->perfiles;
    }

    public function setPerfiles(string $perfiles): self
    {
        $this->perfiles = $perfiles;
        return $this;
    }

    public function getAreaConocimiento(): string
    {
        return $this->areaConocimiento;
    }

    public function setAreaConocimiento(string $areaConocimiento): self
    {
        $this->areaConocimiento = $areaConocimiento;
        return $this;
    }
}
