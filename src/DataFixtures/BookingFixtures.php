<?php

namespace App\DataFixtures;

use App\Entity\Booking;
use App\Entity\Restaurant;
use App\Entity\User;
use DateTime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use DateTimeImmutable;
use Faker;

class BookingFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create();

        for ($i = 1; $i <= 50; $i++) {
            /** @var User $client */
            $client = $this->getReference('user' . random_int(1, 20), User::class);

            /** @var Restaurant $restaurant */
            $restaurant = $this->getReference('restaurant' . random_int(1, 20), Restaurant::class);

            $booking = (new Booking())
                ->setGuestNumber(random_int(1, 10))
                ->setOrderDate(new DateTimeImmutable())
                ->setOrderHour($faker->dateTime($max = '22:00:00', $timezone = null))
                ->setClient($client)
                ->setRestaurant($restaurant)
                ->setCreatedAt(new DateTime());

            $manager->persist($booking);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [RestaurantFixtures::class];
        return [UserFixtures::class];
    }
}