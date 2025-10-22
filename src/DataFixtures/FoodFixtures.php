<?php

namespace App\DataFixtures;

use App\Entity\Food;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use DateTimeImmutable;
use Faker; 

class FoodFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create();

        for ($i = 1; $i <= 15; $i++) {
            $food = (new Food())
                ->setTitle($faker->title())
                ->setDescription($faker->text())
                ->setPrice(random_int(3, 15))
                ->setCreatedAt(new DateTimeImmutable());

            $manager->persist($food);
            $this->addReference("food" . $i, $food);
        }
        $manager->flush();
    }
}