<?php

namespace App\DataFixtures;

use App\Entity\Utilisateur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UtilisateurFixtures extends Fixture
{
    private $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $users = [
            [
                'email' => 'admin@district.fr',
                'roles' => ['ROLE_ADMIN'],
                'password' => 'admin123',
                'nom' => 'Admin',
                'prenom' => 'Super',
                'telephone' => '0101010101',
                'adresse' => '1 rue du Code',
                'cp' => '75000',
                'ville' => 'Paris'
            ],
            [
                'email' => 'client@district.fr',
                'roles' => ['ROLE_CLIENT'],
                'password' => 'client123',
                'nom' => 'Client',
                'prenom' => 'Lambda',
                'telephone' => '0202020202',
                'adresse' => '2 rue Symfony',
                'cp' => '69000',
                'ville' => 'Lyon'
            ],
        ];

        foreach ($users as $index => $data) {
            $user = new Utilisateur();
            $user->setEmail($data['email']);
            $user->setRoles($data['roles']);
            $user->setNom($data['nom']);
            $user->setPrenom($data['prenom']);
            $user->setTelephone($data['telephone']);
            $user->setAdresse($data['adresse']);
            $user->setCp($data['cp']);
            $user->setVille($data['ville']);

            $hashedPassword = $this->passwordHasher->hashPassword($user, $data['password']);
            $user->setPassword($hashedPassword);

            $manager->persist($user);
            $this->addReference('user_' . $index, $user);
        }

        $manager->flush();
    }
}

