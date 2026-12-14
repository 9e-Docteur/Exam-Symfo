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

use function PHPUnit\Framework\containsEqual;

#[ORM\Entity(repositoryClass: CarEntityRepository::class)]
class CarEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La marque ne peut pas être vide.')]
    #[Assert\Length(min: 2, max: 255)]
    private ?string $marque = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le modèle ne peut pas être vide.')]
    #[Assert\Length(min: 1, max: 255)]
    private ?string $modele = null;

    #[ORM\Column]
    #[Assert\PositiveOrZero(
        message: 'Le kilométrage ne peut pas être négatif.'
    )]
    #[Assert\NotNull(
        message: 'Le kilométrage ne peut pas être vide.'
    )]
    private ?int $km = null;

    #[ORM\Column]
    #[Assert\NotNull(
        message: 'Le prix ne peut pas être vide.'
    )]
    #[Assert\Positive]
    private ?float $price = null;

    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\Positive(
        message: 'Le nombre de propriétaires doit être positif.'
    )]
    #[Assert\NotNull(
        message: 'Le nombre de propriétaires ne peut pas être vide.'
    )]
    private ?int $nb_owners = null;

    #[ORM\Column]
    // 0 = voiture électrique (pas de cylindrée)
    #[Assert\NotNull(message: 'La cylindrée ne peut pas être vide (0 pour une électrique).')]
    #[Assert\PositiveOrZero(message: 'La cylindrée ne peut pas être négative.')]
    private ?int $cyl = null;

    #[ORM\Column]
    #[Assert\NotNull(
        message: 'La puissance ne peut pas être vide.'
    )]
    #[Assert\Positive(
        message: 'La puissance doit être positive.'
    )]
    private ?int $puissance = null;

    #[ORM\Column(type: Types::SIMPLE_ARRAY, enumType: Carburant::class)]
    #[Assert\Count(min: 1, minMessage: 'Choisis au moins un carburant.')]
    private array $carburant = [];

    #[ORM\Column]
    #[Assert\NotNull(
        message: 'L\'année de mise en circulation ne peut pas être vide.'
    )]
    #[Assert\Range(min: 1900, max: 2100, notInRangeMessage: 'L\'année de mise en circulation doit être comprise entre {{ min }} et {{ max }}.')]
    private ?int $first_year = null;

    #[ORM\Column(enumType: Trans::class)]
    #[Assert\NotNull(
        message: 'La transmission ne peut pas être vide.'
    )]
    private ?Trans $transmission = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La description ne peut pas être vide.')]
    #[Assert\Length(min: 20, max: 255)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(max: 255)]
    #[Assert\NotBlank(message: 'Les options ne peuvent pas être vides.')]
    private ?string $options = null;

    #[ORM\Column(length: 255)]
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

    /**
     * Retourne le chemin de l'image de couverture, utilisable dans un attribut src.
     *
     * - URL externe (commence par « http », ex : fixtures) : renvoyée telle quelle.
     * - Fichier uploadé : préfixé par le dossier /uploads/cars/.
     *
     * @return string|null Chemin ou URL de la cover, null si aucune cover n'est définie
     */
    public function getImageSRC(): ?string
    {
        if ($this->cover === null) {
            return null;
        }

        if (str_starts_with($this->cover, 'http')) {
            return $this->cover;
        }

        return '/uploads/cars/' . $this->cover;
    }
}
