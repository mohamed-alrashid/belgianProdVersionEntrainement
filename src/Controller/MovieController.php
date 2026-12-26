<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Entity\Review;
use App\Form\MovieType;
use App\Form\ReviewType;
use App\Repository\CategorieRepository;
use App\Repository\MovieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\Id;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/movie')]
final class MovieController extends AbstractController
{
    #[Route(name: 'app_movie_index', methods: ['GET'])]
    public function index(Request $request, MovieRepository $movieRepository, CategorieRepository $categorieRepository): Response
    {
        // on récupère le paramètre ?q=.... dans l'URL
        $search = $request->query->get('q');
        $typeMovie = $request->query->get('typeMovie');

        if ($search){
            $movies = $movieRepository->searchByTitle($search);
        }elseif($typeMovie){
            $movies = $movieRepository->findBy(['categorie' => $typeMovie]);
        }
        else{
            $movies = $movieRepository->findAll();
        }

        return $this->render('movie/index.html.twig', [
            'movies' => $movies,
            'categories' => $categorieRepository->findAll(),
            'search' => $search,
            'typeMovie' => $typeMovie,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/new', name: 'app_movie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $movie = new Movie();
        $form = $this->createForm(MovieType::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($movie);
            $entityManager->flush();

            $this->addFlash('success', 'Le film a bein été ajouté !');

            return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/new.html.twig', [
            'movie' => $movie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_movie_show', methods: ['GET', 'POST'])]
    public function show(Movie $movie, Request $request, EntityManagerInterface $entityManager): Response
    {
        $review = new Review();
        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            if(!$this->getUser()){
                $this->addFlash('danger', 'Vous devez être connecté pour poster un avis.');
                return $this->redirectToRoute('app_login');
            }

            // on remplit automatiquemnet les champs cachés
            $review->setMovie($movie);
            $review->setUser($this->getUser());
            $review->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($review);
            $entityManager->flush();

            $this->addFlash('success', 'Merci pour votre avis !');

            return $this->redirectToRoute('app_movie_show', ['id' => $movie->getId()]);
        }
        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
            'reviewForm' => $form,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id}/edit', name: 'app_movie_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Movie $movie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MovieType::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('warning', 'Le film a bein été modifié !');

            return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/edit.html.twig', [
            'movie' => $movie,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id}', name: 'app_movie_delete', methods: ['POST'])]
    public function delete(Request $request, Movie $movie, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$movie->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($movie);
            $entityManager->flush();

            $this->addFlash('danger', 'Le film a été supprimé !');
        }

        return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/review/{id}', name: 'app_review_delete', methods: ['POST'])]
    public function deleteReview(Review $review, Request $request, EntityManagerInterface $entityManager): Response
    {
        $movieId = $review->getMovie()->getId();
        
        if ($review->getUser() !== $this->getUser() && !$this->isGranted('ROLE_USER')) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer cet avis.');
        }

        if ($this->isCsrfTokenValid('delete_review_'.$review->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($review);
            $entityManager->flush();

            $this->addFlash('danger', 'Votre commentaire a bien été supprimé!');
        }

        return $this->redirectToRoute('app_movie_show', ['id' => $movieId]);
    }
}
