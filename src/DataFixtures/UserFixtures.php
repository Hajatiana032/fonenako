<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use libphonenumber\PhoneNumberUtil;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public const USER_REFERENCE = 'user';

    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher, private readonly PhoneNumberUtil $phoneNumber) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $phone_prefixes = ['032', '033', '034', '037', '038'];

        $johnDoe = new User();
        $johnDoe->setEmail("johndoe@email.com")
            ->setFirstname("John")->setLastname("Doe")
            ->setPhone($this->phoneNumber->parse("0329250604", "MG"))
            ->setPassword($this->passwordHasher->hashPassword($johnDoe, "password"))
            ->setUsername($johnDoe->getFirstname() . ' ' . $johnDoe->getLastname());

        $manager->persist($johnDoe);
        $this->addReference(self::USER_REFERENCE, $johnDoe);

        for ($i = 0; $i < 10; $i++) {
            $phone_operator = array_rand($phone_prefixes);
            $operator_value = $phone_prefixes[$phone_operator];
            $phone = $operator_value . mt_rand(1000000, 9999999);

            $user = new User();
            $user->setFirstname($faker->firstName())
                ->setLastname($faker->lastName())
                ->setEmail($user->getFirstname() . $user->getLastname() . '@email.com')
                ->setPassword($this->passwordHasher->hashPassword($user, "password"))
                ->setPhone($this->phoneNumber->parse($phone, "MG"))
                ->setUsername($user->getFirstname() . ' ' . $user->getLastname());

            $manager->persist($user);
            $this->setReference(self::USER_REFERENCE, $user);
        }

        $manager->flush();
    }
}
