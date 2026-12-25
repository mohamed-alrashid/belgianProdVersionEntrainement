<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
       $data = [
            [
                'username' => 'Mohamed',
                'roles' => ['ROLE_ADMIN'],
                'password' => 'epfc',
                
            ],
             [
                'username' => 'Alex',
                'roles' => ['ROLE_USER'],
                'password' => 'epfc',
                
            ],
        ];

        foreach($data as $item){
            $user = new User();
            $user->setUsername($item['username']);
            $user->setRoles($item['roles']);

            $hashedPassword = $this->passwordHasher->hashPassword($user, $item['password']);
            $user->setPassword($hashedPassword);

            $manager->persist($user);
        }

        $manager->flush();
    }
}
