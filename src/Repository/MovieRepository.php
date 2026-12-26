<?php

namespace App\Repository;

use App\Entity\Movie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Movie>
 */
class MovieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Movie::class);
    }

//    /**
//     * @return Movie[] Returns an array of Movie objects
//     */
    public function searchByTitle(string $keyword): array
    {
        return $this->createQueryBuilder('m') // 'm' est l'alias pour la table Movie
            ->leftJoin('m.categorie', 'c') // 'c' est l'alias pour la catégorie liée au film
            ->andWhere('m.title LIKE :val OR c.name LIKE :val') //Condition Sql titre 
            ->setParameter('val', '%' . $keyword . '%') // % permet de chercher le mot n'importe ou dans le titre
            ->orderBy('m.title', 'ASC')
            ->getQuery()  // Génère la requête
            ->getResult() // Exécute et retourne un tableau de films
        ;
    }

//    public function findOneBySomeField($value): ?Movie
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
