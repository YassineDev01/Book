<?php

namespace App\DataFixtures;

use App\Entity\Author;
use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $listAuthor = [];
        $faker = Factory::create('fr_FR');
         
        for ($i = 1; $i < 10; $i++) {
            $author = new Author();
            $author->setFirstName($faker->firstName());
            $author->setLastName($faker->lastName());

            $manager->persist($author);
            $listAuthor[] = $author;
        }

        for ($i = 0; $i < 20; $i++) {
            $livre = new Book();
            $livre->setTitle('Livre ' . $i);
            $livre->setCoverText('Quatrième de couverture numéro : ' . $i);

            $livre->setAuthor($faker->randomElement($listAuthor));

            $manager->persist($livre);
        }

        $manager->flush();
    }
}