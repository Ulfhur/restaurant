<?php

namespace App\DataFixtures;

use App\Entity\Menu;
use App\Entity\Restaurant;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use DateTimeImmutable;
use Faker; 

class MenuFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create();

        for ($i = 1; $i <= 4; $i++) {
            /** @var Restaurant $restaurant */
            $restaurant = $this->getReference('restaurant' . random_int(1, 20), Restaurant::class);
            
            $menu = (new Menu())
                ->setTitle($faker->title())
                ->setSlug($faker->slug())
                ->setRestaurant($restaurant)
                ->setCreatedAt(new DateTimeImmutable());

            $manager->persist($menu);
            $this->addReference("menu" . $i, $menu);
        }
        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [RestaurantFixtures::class];
    }
}