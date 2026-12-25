<?php

namespace App\DataFixtures;

use App\Entity\Actor;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ActorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            [
                'lastname' => 'Keanu',
                'firstname' => 'Reeves',
                'birthday' => '1964-09-02',
                'gender' => 'M',
                'ref' => 'act_keanu',
                'image' => 'Keanu.jpg',
            ],
            [
                'lastname' => 'Scarlett',
                'firstname' => 'Johansson',
                'birthday' => '1984-11-22',
                'gender' => 'F',
                'ref' => 'act_scarlett',
                'image' => 'scarlett.jpg',
            ],
            [
                'lastname' => 'Omar',
                'firstname' => 'Sy',
                'birthday' => '1978-01-20',
                'gender' => 'M',
                'ref' => 'act_omar',
                'image' => 'omar.jpg',
            ],
        ];

        foreach($data as $item){
            $actor = new Actor();
            $actor->setLastname($item['lastname']);
            $actor->setFirstname($item['firstname']);
            $actor->setBirthday(new \DateTime($item['birthday']));
            $actor->setGender($item['gender']);
            $actor->setImage($item['image']);
            
            $this->addReference($item['ref'], $actor);
            $manager->persist($actor);
        }

        $manager->flush();
    }
}
