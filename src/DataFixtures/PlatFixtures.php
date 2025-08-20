<?php

namespace App\DataFixtures;

use App\Entity\Plat;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class PlatFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $plats = [
            ['libelle' => 'Pizza Margherita', 'description' => 'Classique avec tomates, mozzarella et basilic.', 'prix' => 8.50, 'image' => 'margherita.jpg', 'categorie' => 'categorie_0'],
            ['libelle' => 'Pizza Reine', 'description' => 'Jambon, champignons et fromage.', 'prix' => 10.00, 'image' => 'reine.jpg', 'categorie' => 'categorie_0'],
            ['libelle' => 'Cheeseburger', 'description' => 'Boeuf, cheddar et sauce maison.', 'prix' => 7.90, 'image' => 'cheeseburger.jpg', 'categorie' => 'categorie_1'],
            ['libelle' => 'Double Burger', 'description' => 'Deux steaks, fromage, salade.', 'prix' => 11.50, 'image' => 'doubleburger.jpg', 'categorie' => 'categorie_1'],
            ['libelle' => 'Tiramisu', 'description' => 'Dessert italien au café et mascarpone.', 'prix' => 5.00, 'image' => 'tiramisu.jpg', 'categorie' => 'categorie_2'],
        ];

        foreach ($plats as $index => $data) {
            $plat = new Plat();
            $plat->setLibelle($data['libelle']);
            $plat->setDescription($data['description']);
            $plat->setPrix($data['prix']);
            $plat->setImage($data['image']);
            $plat->setCategorie($this->getReference($data['categorie']));
            $manager->persist($plat);

            $this->addReference('plat_' . $index, $plat);
        }

        $manager->flush();
    }

    public function getDependencies()
    {
        return [
            CategorieFixtures::class,
        ];
    }
}
