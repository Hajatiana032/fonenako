<?php

namespace App\DataFixtures;

use App\Entity\Property;
use App\Entity\User;
use App\Enum\PropertyCategory;
use App\Enum\PropertyType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class PropertyFixtures extends Fixture implements DependentFixtureInterface
{
    private const LOCATION = __DIR__ . '/../Data/data.csv';
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $locations = $this->loadLocations(self::LOCATION);

        for ($i = 0; $i < 30; $i++) {
            $property = new Property();
            $property->setTitle($faker->sentence())
                ->setLocation($faker->randomElement($locations))
                ->setDescription($faker->paragraph())
                ->setLandArea(mt_rand(100, 1000))
                ->setLivingArea(mt_rand(100, 900))
                ->setPrice(mt_rand(200000, 250000000))
                ->setPropertyCategory($faker->randomElement(PropertyCategory::cases()))
                ->setPropertyType($faker->randomElement(PropertyType::cases()))
                ->setUser($this->getReference(UserFixtures::USER_REFERENCE, User::class));

            $manager->persist($property);
        }
        $manager->flush();
    }

    private function loadLocations(string $path)
    {
        $locations = [];
        $handle = fopen($path, 'r');

        fgetcsv($handle, 0, ';');

        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            if (count($row) < 6) {
                continue;
            }

            [, $fokontany, $kaomina, $distrika, $region, $province] = array_map('trim', $row);
            $locations[] = implode(',', [$fokontany, $kaomina, $distrika, $region, $province]);
        }

        fclose($handle);

        return $locations;
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }
}
