<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Menu;
use App\Entity\MenuCategory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use DateTimeImmutable;

class PictureFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 2; $i++) {
            /** @var Menu $menu */
            $menu = $this->getReference('menu' . random_int(1, 4), Menu::class);
            /** @var Category $category*/
            $category = $this->getReference('category' . random_int(1, 5), Category::class);

            $menuCategory = (new MenuCategory())
                ->setCategoryId($category)
                ->setMenuId($menu);

            $manager->persist($menuCategory);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [MenuFixtures::class];
        return [Category::class];
    }
}