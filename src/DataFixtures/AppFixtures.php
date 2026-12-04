<?php

namespace App\DataFixtures;

use App\Entity\Galerie;
use App\Entity\User;
use App\Entity\Voiture;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        //Admin
        $admin = new User();
        $admin->setNom("Admin")
            ->setPrenom("Admin")
            ->setEmail("admin@myepse.be")
            ->setPassword($this->passwordHasher->hashPassword($admin, "password"))
            ->setRoles(["ROLE_ADMIN"]);
        $manager->persist($admin);

        //Users
        for ($u = 1; $u <= 5; $u++) {
            $user = new User();
            $user->setNom($faker->lastName())
                ->setPrenom($faker->firstName())
                ->setEmail($faker->unique()->email())
                ->setPassword($this->passwordHasher->hashPassword($user, "password"))
                ->setRoles(["ROLE_USER"]);
            $manager->persist($user);
        }

        //Voiture
        $marques = [
            'Renault' => ['Clio', 'Megane', 'Captur'],
            'Peugeot' => ['208', '308', '3008'],
            'BMW'     => ['Serie 1', 'Serie 3', 'X1'],
            'Audi'    => ['A3', 'A4', 'Q3'],
            'Toyota'  => ['Yaris', 'Corolla', 'RAV4'],
        ];
        $carburants    = ['Essence', 'Diesel', 'Hybride', 'Électrique'];
        $transmissions = ['Manuelle', 'Automatique'];
        $options       = ['GPS', 'Climatisation', 'Caméra de recul', 'Toit ouvrant', 'Sièges chauffants'];

        for ($i = 1; $i <= 15; $i++) {
            $marque = $faker->randomElement(array_keys($marques));

            $voiture = new Voiture();
            $voiture->setMarque($marque)
                ->setModele($faker->randomElement($marques[$marque]))
                ->setImageCover('https://picsum.photos/id/' . $i . '/1000/350')
                ->setKm(rand(5000, 200000))
                ->setPrix(rand(5000, 45000))
                ->setNbProprietaires(rand(1, 4))
                ->setCylindre($faker->randomElement([1000, 1200, 1500, 1600, 2000]))
                ->setPuissance(rand(70, 250))
                ->setCarburant($faker->randomElement($carburants))
                ->setAnneeCirculation(rand(2010, 2024))
                ->setTransmission($faker->randomElement($transmissions))
                ->setDescription('<p>' . join('</p><p>', $faker->paragraphs(3)) . '</p>')
                ->setOptions(implode(', ', $faker->randomElements($options, 3)));

            $manager->persist($voiture);

            //Galerie
            for ($j = 1; $j <= rand(3, 6); $j++) {
                $galerie = new Galerie();
                $galerie->setPath('https://picsum.photos/id/' . ($i + $j) . '/900')
                    ->setVoiture($voiture);
                $manager->persist($galerie);
            }
        }

        $manager->flush();
    }
}