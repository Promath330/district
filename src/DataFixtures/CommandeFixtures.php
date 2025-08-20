<?php

namespace App\DataFixtures;

use App\Entity\Commande;
use App\Entity\Detail;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class CommandeFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Créons 3 commandes
        for ($i = 0; $i < 3; $i++) {
            $commande = new Commande();
            $commande->setDateCommande(new \DateTime());
            $commande->setEtat(1); // enregistrée
            $commande->setUtilisateur($this->getReference('user_1')); // le client

            // Ajoutons 2 plats par commande
            for ($j = 0; $j < 2; $j++) {
                $detail = new Detail();
                $plat = $this->getReference('plat_' . rand(0, 4));
                $detail->setPlat($plat);
                $detail->setQuantite(rand(1, 3));
                $detail->setCommande($commande);
                $detail->setTotal($plat->getPrix() * $detail->getQuantite());

                $manager->persist($detail);
            }

            $manager->persist($commande);
        }

        $manager->flush();
    }

    public function getDependencies()
    {
        return [
            UtilisateurFixtures::class,
            PlatFixtures::class,
        ];
    }
}
