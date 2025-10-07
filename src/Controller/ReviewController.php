<?php

namespace App\Controller;

use App\Repository\PlayerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ReviewRepository;
use App\Entity\Review;
use Symfony\Component\HttpFoundation\Request;

final class ReviewController extends AbstractController
{


#[Route('user/review/new', name: 'app_review_new', methods: ['GET','POST'])]
public function new(
    Request $request,
    PlayerRepository $playerRepository,
    ReviewRepository $reviewRepository
): Response
{
    $user = $this->getUser();

    if (!$user) {
        $this->addFlash('error', 'You must be logged in to post a review.');
        return $this->redirectToRoute('app_login');
    }

    $players = $playerRepository->findAll();

    if ($request->isMethod('POST')) {
        $playerId = $request->request->get('player');
        $rating = (int) $request->request->get('rating');
        $content = trim($request->request->get('content'));

        $player = $playerRepository->find($playerId);
        if (!$player) {
            $this->addFlash('error', 'Player not found.');
            return $this->redirectToRoute('app_review_new');
        }

        // Vérifie si l'utilisateur a déjà posté un avis pour ce joueur
        $existingReview = $reviewRepository->findOneBy([
            'player' => $player,
            'User' => $user, // majuscule pour correspondre à la propriété actuelle
        ]);

        if ($existingReview) {
            $this->addFlash('error', 'You have already posted a review for this player.');
            return $this->redirectToRoute('app_review_new');
        }

        // Crée et sauvegarde la review
        $review = new Review();
        $review->setPlayer($player);
        $review->setUser($user); // setter actuel avec majuscule
        $review->setMark($rating);
        $review->setComment($content);
        $review->setCreationDate(new \DateTime());

        $reviewRepository->save($review, true);

        $this->addFlash('success', 'Review added successfully!');
        return $this->redirectToRoute('app_review_my_reviews');
    }

    return $this->render('review/new.html.twig', [
        'players' => $players,
    ]);
}


    #[Route('/myreviews', name: 'app_review_my_reviews', methods: ['GET'])]
    public function myReviews(ReviewRepository $reviewRepository): Response
    {
        // Récupère l'utilisateur courant
        $user = $this->getUser();

        if (!$user) {
            $this->addFlash('error', 'You must be logged in to view your reviews.');
            return $this->redirectToRoute('app_login');
        }

        // Récupère toutes les reviews de l'utilisateur, triées par date décroissante
        $reviews = $reviewRepository->findBy(
            ['User' => $user],
            ['CreationDate' => 'DESC']
        );

        return $this->render('review/myreviews.html.twig', [
            'reviews' => $reviews,
        ]);
    }

    #[Route('/review/{playerId}', name: 'app_review_player')]
    public function playerReviews(ReviewRepository $reviewRepository, PlayerRepository $playerRepository, int $playerId): Response
    {
        $player = $playerRepository->find($playerId);

        if (!$player) {
            throw $this->createNotFoundException('Player not found');
        }
        return $this->render('review/player.html.twig', [
            'controller_name' => 'ReviewController',
            'player' => $player,
            'reviews' => $reviewRepository->findBy(['player' => $playerId]),
        ]);
    }
}

