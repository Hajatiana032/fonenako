<?php

namespace App\DataFixtures;

use App\Entity\Property;
use App\Entity\User;
use App\Enum\PropertyCategory;
use App\Enum\PropertyType;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Faker\Generator;
use Symfony\Component\String\Slugger\SluggerInterface;

class PropertyFixtures extends Fixture implements DependentFixtureInterface
{
    private const LOCATION = __DIR__ . '/../Data/data.csv';

    public function __construct(private readonly SluggerInterface $slugger) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $locations = $this->loadLocations(self::LOCATION);

        for ($i = 0; $i < 5; $i++) {
            $this->createProperty($faker, $locations, 'john-doe', $manager);
        }


        for ($i = 0; $i < 30; $i++) {
            $this->createProperty($faker, $locations, $faker->numberBetween(0, 9), $manager);
        }

        $manager->flush();
    }

    /**
     * Undocumented function
     *
     * @param string|integer $reference
     * @return void
     */
    public function createProperty(Generator $faker, array $locations, string|int $reference, ObjectManager $manager): void
    {
        $category = $faker->randomElement(PropertyCategory::cases());


        $property = new Property();
        $property->setTitle($faker->sentence(3))
            ->setLocation($faker->randomElement($locations))
            ->setDescription($faker->paragraph())
            ->setLandArea($faker->numberBetween(100, 1000))
            ->setLivingArea($faker->numberBetween(100, 900))
            ->setPropertyCategory($faker->randomElement(PropertyCategory::cases()))
            ->setPrice(
                $category === PropertyCategory::FORSALE ? $faker->numberBetween(20000000, 250000000) : $faker->numberBetween(200000, 3000000)
            )
            ->setPropertyType($faker->randomElement(PropertyType::cases()))
            ->setSlug($this->slugger->slug($property->getTitle())->lower())
            ->setCreatedAt(DateTimeImmutable::createFromMutable($faker->dateTimeBetween("-7 days", 'now')))
            ->setupdatedAt(DateTimeImmutable::createFromMutable($faker->dateTimeBetween("-1 days", 'now')))
            ->setUser($this->getReference(UserFixtures::USER_REFERENCE . $reference, User::class));

        $manager->persist($property);
    }

    /**
     * Undocumented function
     *
     * @param string $path
     * @return array
     */
    private function loadLocations(string $path): array
    {
        $locations = [];
        $handle = fopen($path, 'r');

        fgetcsv($handle, 0, ';');

        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            if (count($row) < 6) {
                continue;
            }

            [, $fokontany, $kaomina] = array_map('trim', $row);
            $locations[] = implode(',', [$fokontany, $kaomina]);
        }

        fclose($handle);

        return $locations;
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }
}
