<?php

namespace App\Fixtures;

use App\Fixtures\Story\DevelopmentStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class DevelopmentFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        DevelopmentStory::load();
    }
}
