<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategorieFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [
            ['libelle' => 'Pizzas', 'image' => 'pizza.jpg', 'active' => true],
            ['libelle' => 'Burgers', 'image' => 'burger.jpg', 'active' => true],
            ['libelle' => 'Desserts', 'image' => 'dessert.jpg', 'active' => true],
        ];

        foreach ($categories as $index => $data) {
            $categorie = new Categorie();
            $categorie->setLibelle($data['libelle']);
            $categorie->setImage($data['image']);
            $categorie->setActive($data['active']);
            $manager->persist($categorie);

            // On enregistre une référence pour l'utiliser dans les autres fixtures
            $this->addReference('categorie_' . $index, $categorie);
        }

        $manager->flush();
    }
}
