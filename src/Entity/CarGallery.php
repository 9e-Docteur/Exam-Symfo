<?php

namespace App\Entity;

use App\Repository\CarGalleryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CarGalleryRepository::class)]
class CarGallery
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'images')]
    #[ORM\JoinColumn(nullable: false)]
    private ?CarEntity $car = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCar(): ?CarEntity
    {
        return $this->car;
    }

    public function setCar(?CarEntity $car): static
    {
        $this->car = $car;

        return $this;
    }
}
