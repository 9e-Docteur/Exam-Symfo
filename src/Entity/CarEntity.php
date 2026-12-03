<?php

namespace App\Entity;

use App\Enum\Carburant;
use App\Enum\Trans;
use App\Repository\CarEntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: CarEntityRepository::class)]
class CarEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $marque = null;

    #[ORM\Column(length: 255)]
    private ?string $modele = null;

    #[ORM\Column]
    private ?int $km = null;

    #[ORM\Column]
    private ?float $price = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $nb_owners = null;

    #[ORM\Column]
    private ?int $cyl = null;

    #[ORM\Column]
    private ?int $puissance = null;

    #[ORM\Column(type: Types::SIMPLE_ARRAY, enumType: Carburant::class)]
    private array $carburant = [];

    #[ORM\Column]
    private ?int $first_year = null;

    #[ORM\Column(enumType: Trans::class)]
    private ?Trans $transmission = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    private ?string $options = null;

    #[ORM\Column(length: 255)]
    #[Assert\Url(
        message: 'The cover must be a valid URL.',
    )]
    private ?string $cover = null;

        /**
     * @var Collection<int, CarGallery>
     */
    #[ORM\OneToMany(targetEntity: CarGallery::class, mappedBy: 'car', orphanRemoval: true)]
    #[Assert\Valid()]
    private Collection $images;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    public function __construct()
    {
        $this->images = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getKm(): ?int
    {
        return $this->km;
    }

    public function setKm(int $km): static
    {
        $this->km = $km;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getNbOwners(): ?int
    {
        return $this->nb_owners;
    }

    public function setNbOwners(int $nb_owners): static
    {
        $this->nb_owners = $nb_owners;

        return $this;
    }

    public function getCyl(): ?int
    {
        return $this->cyl;
    }

    public function setCyl(int $cyl): static
    {
        $this->cyl = $cyl;

        return $this;
    }

    public function getPuissance(): ?int
    {
        return $this->puissance;
    }

    public function setPuissance(int $puissance): static
    {
        $this->puissance = $puissance;

        return $this;
    }

    /**
     * @return Carburant[]
     */
    public function getCarburant(): array
    {
        return $this->carburant;
    }

    public function setCarburant(array $carburant): static
    {
        $this->carburant = $carburant;

        return $this;
    }

    public function getFirstYear(): ?int
    {
        return $this->first_year;
    }

    public function setFirstYear(int $first_year): static
    {
        $this->first_year = $first_year;

        return $this;
    }

    public function getTransmission(): ?Trans
    {
        return $this->transmission;
    }

    public function setTransmission(Trans $transmission): static
    {
        $this->transmission = $transmission;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getOptions(): ?string
    {
        return $this->options;
    }

    public function setOptions(string $options): static
    {
        $this->options = $options;

        return $this;
    }

    public function getCover(): ?string
    {
        return $this->cover;
    }

    public function setCover(string $cover): static
    {
        $this->cover = $cover;

        return $this;
    }

    /**
     * @return Collection<int, CarGallery>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(CarGallery $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setCar($this);
        }

        return $this;
    }

    public function removeImage(CarGallery $image): static
    {
        if ($this->images->removeElement($image)) {
            // set the owning side to null (unless already changed)
            if ($image->getCar() === $this) {
                $image->setCar(null);
            }
        }

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }
}
