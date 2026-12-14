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

    #[ORM\Column(length: 255)]
    private ?string $filename = null;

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

    public function getFilename(): ?string
    {
        return $this->filename;
    }

    public function setFilename(string $filename): static
    {
        $this->filename = $filename;

        return $this;
    }

    /**
     * Retourne le chemin de l'image de galerie, utilisable dans un attribut src.
     *
     * - URL externe (commence par « http », ex : fixtures) : renvoyée telle quelle.
     * - Fichier uploadé : préfixé par le dossier uploads/cars/.
     *
     * @return string|null Chemin ou URL de l'image, null si aucun nom de fichier n'est défini
     */
    public function getImageSRC(): ?string
    {
        if ($this->filename === null) {
            return null;
        }

        if (str_starts_with($this->filename, 'http')) {
            return $this->filename;
        }

        return 'uploads/cars/' . $this->filename;
    }
}
