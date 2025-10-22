<?php

namespace App\Entity;

use App\Repository\DepartementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DepartementRepository::class)]
class Departement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $id_dep = null;

    #[ORM\Column(length: 20)]
    private ?string $mat = null;

    #[ORM\Column(length: 35)]
    private ?string $home = null;

    /**
     * @var Collection<int, faculte>
     */
    #[ORM\OneToMany(targetEntity: faculte::class, mappedBy: 'id_', orphanRemoval: true)]
    private Collection $id_fac;

    public function __construct()
    {
        $this->id_fac = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdDep(): ?int
    {
        return $this->id_dep;
    }

    public function setIdDep(int $id_dep): static
    {
        $this->id_dep = $id_dep;

        return $this;
    }

    public function getMat(): ?string
    {
        return $this->mat;
    }

    public function setMat(string $mat): static
    {
        $this->mat = $mat;

        return $this;
    }

    public function getHome(): ?string
    {
        return $this->home;
    }

    public function setHome(string $home): static
    {
        $this->home = $home;

        return $this;
    }

    /**
     * @return Collection<int, faculte>
     */
    public function getIdFac(): Collection
    {
        return $this->id_fac;
    }

    public function addIdFac(faculte $idFac): static
    {
        if (!$this->id_fac->contains($idFac)) {
            $this->id_fac->add($idFac);
            $idFac->setId($this);
        }

        return $this;
    }

    public function removeIdFac(faculte $idFac): static
    {
        if ($this->id_fac->removeElement($idFac)) {
            // set the owning side to null (unless already changed)
            if ($idFac->getId() === $this) {
                $idFac->setId(null);
            }
        }

        return $this;
    }
}
