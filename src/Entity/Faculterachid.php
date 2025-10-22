<?php

namespace App\Entity;

use App\Repository\FaculterachidRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FaculterachidRepository::class)]
class Faculterachid
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $cnss = null;

    /**
     * @var Collection<int, Departementrachid>
     */
    #[ORM\OneToMany(
        targetEntity: Departementrachid::class,
        mappedBy: 'faculterachid',
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $departementrachids;

    public function __construct()
    {
        $this->departementrachids = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getCnss(): ?string
    {
        return $this->cnss;
    }

    public function setCnss(string $cnss): static
    {
        $this->cnss = $cnss;

        return $this;
    }

    /**
     * @return Collection<int, Departementrachid>
     */
    public function getDepartementrachids(): Collection
    {
        return $this->departementrachids;
    }

    public function addDepartementrachid(Departementrachid $departementrachid): static
    {
        if (!$this->departementrachids->contains($departementrachid)) {
            $this->departementrachids->add($departementrachid);
            $departementrachid->setFaculterachid($this);
        }

        return $this;
    }

    public function removeDepartementrachid(Departementrachid $departementrachid): static
    {
        if ($this->departementrachids->removeElement($departementrachid)) {
            // set the owning side to null (unless already changed)
            if ($departementrachid->getFaculterachid() === $this) {
                $departementrachid->setFaculterachid(null);
            }
        }

        return $this;
    }
}
