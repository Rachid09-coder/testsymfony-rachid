<?php

namespace App\Entity;

use App\Repository\DepartementrachidRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DepartementrachidRepository::class)]
class Departementrachid
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $mat = null;

    #[ORM\ManyToOne(inversedBy: 'departementrachids')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Faculterachid $faculterachid = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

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

    public function getFaculterachid(): ?Faculterachid
    {
        return $this->faculterachid;
    }

    public function setFaculterachid(?Faculterachid $Faculterachid): static
    {
        $this->Faculterachid = $Faculterachid;

        return $this;
    }
}
