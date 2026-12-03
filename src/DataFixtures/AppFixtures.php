<?php

namespace App\DataFixtures;

use App\Entity\CarEntity;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
       $faker = Factory::create('fr_FR');
       for ($i = 0; $i < 10; $i++) {
            $car = new CarEntity();
            $car->setMarque($faker->company);
            $car->setModele($faker->word);
            $car->setFirstYear($faker->year);
            $car->setNbOwners($faker->numberBetween(1, 5));
            $car->setKm($faker->numberBetween(10000, 200000));
            $car->setTransmission(\App\Enum\Trans::auto);
            $car->setCarburant([\App\Enum\Carburant::Essence95]);
            $car->setPrice($faker->numberBetween(5000, 50000));
            $car->setCyl($faker->numberBetween(1000, 5000));
            $car->setPuissance($faker->numberBetween(50, 400));
            $car->setDescription($faker->paragraph);
            $car->setOptions($faker->sentence);
            $car->setCover($faker->imageUrl(640, 480, 'cars', true));
            $car->setSlug($faker->slug);
            $manager->persist($car);
        }

        $manager->flush();
    }
}
