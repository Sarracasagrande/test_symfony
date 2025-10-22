<?php

namespace App\Entity;

use App\Repository\FaculteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FaculteRepository::class)]
class Faculte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;


    #[ORM\Column(length: 35)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $cnss = null;

    #[ORM\ManyToOne(inversedBy: 'id_fac')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Departement $id_ = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }


    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getCnss(): ?int
    {
        return $this->cnss;
    }

    public function setCnss(int $cnss): static
    {
        $this->cnss = $cnss;

        return $this;
    }
}
