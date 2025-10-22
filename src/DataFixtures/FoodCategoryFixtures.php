<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Food;
use App\Entity\FoodCategory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker;

class FoodCategoryFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create();

        for ($i = 1; $i <= 6; $i++) {
            /** @var Food $food*/
            $food = $this->getReference('food' . random_int(1, 15), Food::class);
            /** @var Category $category*/
            $category = $this->getReference('category' . random_int(1, 5), Category::class);

            $foodCategory = (new FoodCategory())
                ->setTitle($faker->title())
                ->setFoodId($food)
                ->setCategoryId($category);

            $manager->persist($foodCategory);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [FoodFixtures::class];
        return [CategoryFixtures::class];
    }
}