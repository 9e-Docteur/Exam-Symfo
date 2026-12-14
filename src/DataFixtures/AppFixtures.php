<?php

namespace App\DataFixtures;

use App\Entity\CarEntity;
use App\Entity\CarGallery;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Faker\Provider\FakeCar;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{

    public function __construct(
        private readonly UserPasswordHasherInterface $hasher,
    ) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $faker->addProvider(new FakeCar($faker));


        $admin = new User();
        $admin->setEmail('admin@myepse.be');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'LorisEstLeMeilleur'));
        $manager->persist($admin);


        for ($i = 0; $i < 10; $i++) {
            $car = new CarEntity();
            $car->setMarque($faker->vehicleBrand());
            $car->setModele($faker->vehicleModel());
            $car->setFirstYear($faker->year);
            $car->setNbOwners($faker->numberBetween(1, 5));
            $car->setKm($faker->numberBetween(10000, 200000));
            $car->setTransmission(\App\Enum\Trans::auto);
            $car->setCarburant([\App\Enum\Carburant::Essence95]);
            $car->setPrice($faker->numberBetween(5000, 50000));
            $car->setCyl($faker->numberBetween(1000, 5000));
            $car->setPuissance($faker->vehicleEnginePowerValue());
            $car->setDescription($faker->paragraph);
            $car->setOptions($faker->sentence);
            $car->setCover($faker->imageUrl(640, 480, 'cars', true));
            $car->setSlug($faker->slug);

            for ($j = 0; $j < 2; $j++) {
                $image = new CarGallery();
                $image->setFilename($faker->imageUrl(640, 480, 'cars', true));
                $car->addImage($image);
                $manager->persist($image);
            }

            $manager->persist($car);
        }

        $manager->flush();
    }
}
