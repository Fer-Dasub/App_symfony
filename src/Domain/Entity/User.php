<?php

namespace App\Domain\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity]
#[ORM\Table(name: 'usuarios')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 25)]
    private string $nombre;

    #[ORM\Column(type: 'string', length: 25, unique: true)]
    private string $email;

    #[ORM\Column(type: 'string', length: 255, name: 'contraseña')]
    private string $password;

    #[ORM\ManyToOne(targetEntity: CarreraAcademica::class)]
    #[ORM\JoinColumn(name: 'id_carrera', referencedColumnName: 'id', nullable: true)]
    private ?CarreraAcademica $carreraAcademica = null;

    public function __construct(string $nombre, string $email, string $password)
    {
        $this->nombre = $nombre;
        $this->email = $email;
        $this->password = $password;
    }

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

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;
        return $this;
    }

    public function getCarreraAcademica(): ?CarreraAcademica
    {
        return $this->carreraAcademica;
    }

    public function setCarreraAcademica(?CarreraAcademica $carreraAcademica): self
    {
        $this->carreraAcademica = $carreraAcademica;
        return $this;
    }

    // UserInterface methods
    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }
}
