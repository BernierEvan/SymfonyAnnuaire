<?php

namespace App\DataFixtures;

use App\Entity\Player;
use App\Entity\Category;
use App\Entity\Level;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class PlayerFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $categories = $manager->getRepository(Category::class)->findAll();
        $levels = $manager->getRepository(Level::class)->findAll();

        $playersData = [
            ['John', 'Doe', 'john.jpg', '1995-04-10'],
            ['Alice', 'Martin', 'alice.jpg', '1998-09-22'],
            ['Lucas', 'Dupont', 'lucas.jpg', '2000-01-15'],
            ['Emma', 'Bernard', 'emma.jpg', '1992-07-03'],
        ];

        $catCount = count($categories);
        $levelCount = count($levels);

        foreach ($playersData as $index => [$name, $surname, $portrait, $birthdate]) {
            $player = new Player();
            $player->setName($name);
            $player->setSurname($surname);
            $player->setPortrait($portrait);
            $player->setBirthdate(new \DateTime($birthdate));

            // Assigner Category et Level en bouclant sur les listes
            if ($catCount > 0) {
                $player->setCategory($categories[$index % $catCount]);
            }
            if ($levelCount > 0) {
                $player->setLevel($levels[$index % $levelCount]);
            }

            $manager->persist($player);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
            LevelFixtures::class,
        ];
    }
}
