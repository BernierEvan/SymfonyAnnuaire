<?php

namespace App\DataFixtures;

use App\Entity\Review;
use App\Entity\Player;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class ReviewFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Récupération du premier joueur et des deux utilisateurs
        $player = $manager->getRepository(Player::class)->findOneBy([]);
        $adminUser = $manager->getRepository(User::class)->findOneBy(['Email' => 'admin@example.com']);
        $simpleUser = $manager->getRepository(User::class)->findOneBy(['Email' => 'user@example.com']);

        if (!$player || !$adminUser || !$simpleUser) {
            return; // sécurité si les entités n'existent pas
        }

        $reviewsData = [
            [
                'mark' => 5,
                'comment' => 'Excellent joueur, très motivé et performant.',
                'date' => '2024-03-15',
                'user' => $adminUser,
            ],
            [
                'mark' => 3,
                'comment' => 'Bon joueur, mais doit progresser en défense.',
                'date' => '2024-06-10',
                'user' => $simpleUser,
            ],
        ];

        foreach ($reviewsData as $data) {
            $review = new Review();
            $review->setMark($data['mark']);
            $review->setComment($data['comment']);
            $review->setCreationDate(new \DateTime($data['date']));
            $review->setPlayer($player);
            $review->setUser($data['user']);

            $manager->persist($review);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        // S'assurer que les utilisateurs et joueurs sont chargés avant
        return [
            UserFixtures::class,
            PlayerFixtures::class,
        ];
    }
}
