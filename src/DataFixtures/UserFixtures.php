<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher) {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $data = [
            [
                "username" => "bob",
                "password" => "epfc",
                "roles" => ["ROLE_ADMIN"],
            ],
            [
                "username" => "lydia",
                "password" => "epfc",
                "roles" => ["ROLE_USER"],
            ],
        ];

        foreach($data as $row) {
            $user = new User();
            
            $user->setUsername($row["username"]);

            $hashedPassword = $this->passwordHasher->hashPassword($user, $row["password"]);

            $user->setPassword($hashedPassword);
            $user->setRoles($row["roles"]);

            $manager->persist($user);
        }

        $manager->flush();
    }
}
