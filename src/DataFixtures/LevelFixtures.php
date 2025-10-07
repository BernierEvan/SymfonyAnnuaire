<?php

namespace App\DataFixtures;

use App\Entity\Level;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class LevelFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $levels = ['Débutant', 'Intermédiaire', 'Avancé', 'Professionnel'];

        foreach ($levels as $name) {
            $level = new Level();
            $level->setName($name);
            $manager->persist($level);
        }

        $manager->flush();
    }
}
