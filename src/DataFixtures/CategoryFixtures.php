<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use DateTimeImmutable;
use Faker; 

class CategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create();

        for ($i = 1; $i <= 5; $i++) {
            $category = (new Category())
                ->setTitle($faker->title())
                ->setCreatedAt(new DateTimeImmutable());

            $manager->persist($category);
            $this->addReference("category" . $i, $category);
        }
        $manager->flush();
    }
}