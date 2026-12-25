<?php

namespace App\DataFixtures;

use App\Entity\Actor;
use App\Entity\Categorie;
use App\Entity\Movie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class MovieFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            [
                'title' => 'Matrix',
                'description' => 'Un programmeur informatique découvre que le monde dans lequel il vit n\'est qu\'une simulation virtuelle contrôlée par des machines.',
                'categorie' => 'cat_sf',
                'actors' => ['act_keanu'],
                'poster' => 'matrix.jpg',
            ],
            [
                'title' => 'Lucy',
                'description' => 'À la suite d\'une exposition accidentelle à une substance expérimentale, une jeune femme voit ses capacités cérébrales décupler jusqu\'à 100 %.',
                'categorie' => 'cat_action',
                'actors' => ['act_scarlett'],
                'poster' => 'lucy.jpg',
            ],
            [
                'title' => 'Intouchables',
                'description' => 'Un riche aristocrate devenu tétraplégique engage un jeune homme de banlieue comme aide à domicile, donnant naissance à une amitié inattendue.',
                'categorie' => 'cat_drame',
                'actors' => ['act_omar'],
                'poster' => 'intouchables.jpg',
            ],
        ];

        foreach($data as $item){
            $film = new Movie();
            $film->setTitle($item['title']);
            $film->setDescription($item['description']);

            $categorie = $this->getReference($item['categorie'], Categorie::class);
            $film->setCategorie($categorie);

            $film->setPoster($item['poster']);

            foreach($item['actors'] as $acteurRef){
                $acteur = $this->getReference($acteurRef, Actor::class);
                $film->addActor($acteur);
            }

            $manager->persist($film);
        }

        $manager->flush();
    }

    public function getDependencies(): array 
    {
        return [
            CategorieFixtures::class,
            ActorFixtures::class
        ];
    }
}
