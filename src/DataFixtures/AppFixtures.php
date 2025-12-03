<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Painting;
use App\Entity\Technique;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    private const PAINTINGS_URLS = [
        'https://upload.wikimedia.org/wikipedia/commons/thumb/e/ec/Mona_Lisa%2C_by_Leonardo_da_Vinci%2C_from_C2RMF_retouched.jpg/800px-Mona_Lisa%2C_by_Leonardo_da_Vinci%2C_from_C2RMF_retouched.jpg',
        'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a8/Nighthawks_by_Edward_Hopper_1942.jpg/1280px-Nighthawks_by_Edward_Hopper_1942.jpg',
        'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Sandro_Botticelli_-_La_nascita_di_Venere_-_Google_Art_Project_-_edited.jpg/1280px-Sandro_Botticelli_-_La_nascita_di_Venere_-_Google_Art_Project_-_edited.jpg',
        'https://upload.wikimedia.org/wikipedia/commons/thumb/e/ea/Van_Gogh_-_Starry_Night_-_Google_Art_Project.jpg/1280px-Van_Gogh_-_Starry_Night_-_Google_Art_Project.jpg',
        'https://upload.wikimedia.org/wikipedia/commons/thumb/4/48/The_Last_Supper_-_Leonardo_Da_Vinci_-_High_Resolution_32x16.jpg/1280px-The_Last_Supper_-_Leonardo_Da_Vinci_-_High_Resolution_32x16.jpg',
        'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d7/Meisje_met_de_parel.jpg/800px-Meisje_met_de_parel.jpg',
        'https://histoire-image.org/sites/default/files/2021-11/sau04_guillaume_001f.jpg',
        'https://www.creads.com/wp-content/uploads/2021/06/Turquoise-Marilyn_The-Head-of-Marilyn_789.jpg',
        'https://media.beauxarts.com/uploads/2021/07/les-jeunes-ou-la-lettre-vers-1814-1819-francisco-de-goya-y-lucientes-1746-1828-huile-sur-toile--rmn-grand-palais-_-philipp-bernard-964x1443.jpg',
        'https://www.carredartistes.com/fr-fr/content_images/Nouvelle%20collection62.jpg',
        'https://media.beauxarts.com/uploads/2021/07/le_nouveau-ne_c_jean-manuel-salingue_mba-rennes-1300x1073.jpg',
        'https://st.depositphotos.com/1013328/1837/i/450/depositphotos_18370697-stock-illustration-venice-italy.jpg',
    ];

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $categories = [];
        $categoryNames = ['Renaissance', 'Impressionnisme', 'Baroque', 'Surréalisme', 'Art Moderne'];

        foreach ($categoryNames as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
            $categories[] = $category;
        }

        $techniques = [];
        $techniqueNames = ['Huile sur toile', 'Aquarelle', 'Fusain', 'Acrylique', 'Pastel'];

        foreach ($techniqueNames as $name) {
            $technique = new Technique();
            $technique->setName($name);
            $manager->persist($technique);
            $techniques[] = $technique;
        }

        for ($i = 0; $i < 10; $i++) {
            $painting = new Painting();
            $painting->setTitle($faker->words(3, true))
                ->setDescription($faker->paragraph(3))
                ->setCreated($faker->dateTimeBetween('-200 years', 'now'))
                ->setHeight($faker->numberBetween(30, 200))
                ->setWidth($faker->numberBetween(30, 200))
                ->setPublished($faker->boolean(80))
                ->setImage($faker->randomElement(self::PAINTINGS_URLS))

                ->setCategory($faker->randomElement($categories))
                ->setTechnique($faker->randomElement($techniques));

            $manager->persist($painting);
        }

        $manager->flush();
    }
}
