<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategorieFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
         $data = [
            'cat_sf' => 'Science-Fiction',
            'cat_action' => 'Action',
            'cat_drame' => 'Drame', 
        ];

        foreach($data as $reference => $name){
            $categorie = new Categorie();
            $categorie->setName($name);

            $manager->persist($categorie);

            $this->addReference($reference, $categorie);
        }
        
        $manager->flush();
    }
}
