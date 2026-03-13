<?php

namespace App\DataFixtures;

use App\Entity\Advice;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $fixtures = [
            ['text' => 'Pailler les cultures pour conserver l’humidité du sol et limiter les arrosages en période chaude.', 'months' => [5, 6, 7, 8, 9]],
            ['text' => 'Préparer les semis de tomates à l’intérieur avec une bonne lumière et une température stable.', 'months' => [2, 3, 4]],
            ['text' => 'Protéger les plantes sensibles au gel avec un voile d’hivernage et un paillage épais.', 'months' => [11, 12, 1, 2]],
            ['text' => 'Amender le potager avec du compost mûr avant les plantations de printemps.', 'months' => [3, 4, 5]],
            ['text' => 'Aérer le compost avec une fourche pour accélérer la décomposition et limiter les mauvaises odeurs.', 'months' => [4, 5, 6, 9, 10]],
            ['text' => 'Installer des récupérateurs d’eau de pluie avant les périodes sèches pour anticiper les besoins du jardin.', 'months' => [3, 4, 5]],
            ['text' => 'Arroser tôt le matin pour réduire l’évaporation et limiter les maladies sur le feuillage.', 'months' => [5, 6, 7, 8, 9]],
            ['text' => 'Biner légèrement le sol après une pluie pour casser la croûte de surface et favoriser l’infiltration.', 'months' => [4, 5, 6, 7]],
            ['text' => 'Semer les carottes dans un sol finement émietté pour obtenir une levée plus régulière.', 'months' => [3, 4, 5, 6]],
            ['text' => 'Éclaircir les semis trop denses pour laisser assez d’espace au développement des racines.', 'months' => [4, 5, 6, 7]],
            ['text' => 'Surveiller les pucerons et intervenir d’abord avec un jet d’eau avant d’utiliser des solutions naturelles.', 'months' => [4, 5, 6, 7, 8]],
            ['text' => 'Associer les fleurs mellifères au potager pour favoriser la pollinisation des cultures.', 'months' => [3, 4, 5, 6, 7, 8]],
            ['text' => 'Tailler les aromatiques régulièrement pour stimuler la ramification et éviter la montée en graines.', 'months' => [5, 6, 7, 8, 9]],
            ['text' => 'Planifier les rotations de cultures pour limiter l’épuisement du sol et la pression des maladies.', 'months' => [1, 2, 10, 11, 12]],
            ['text' => 'Mettre en place un paillage d’hiver sur les parcelles nues pour protéger la vie du sol.', 'months' => [10, 11, 12, 1]],
            ['text' => 'Nettoyer et désinfecter les tuteurs avant la nouvelle saison pour limiter la transmission des maladies.', 'months' => [1, 2, 3]],
            ['text' => 'Repiquer les jeunes plants par temps couvert pour limiter le stress hydrique après plantation.', 'months' => [4, 5, 6]],
            ['text' => 'Installer un ombrage léger sur les cultures sensibles lors des épisodes de chaleur intense.', 'months' => [6, 7, 8]],
            ['text' => 'Récolter les légumes feuilles le matin pour une meilleure conservation et une texture plus croquante.', 'months' => [4, 5, 6, 7, 8, 9]],
            ['text' => 'Laisser monter quelques plantes en graines pour produire ses semences et favoriser la biodiversité.', 'months' => [7, 8, 9, 10]],
            ['text' => 'Préparer les planches de culture d’automne en incorporant un compost bien mûr.', 'months' => [8, 9, 10]],
            ['text' => 'Protéger les semis de printemps des limaces avec des barrières physiques et une surveillance régulière.', 'months' => [3, 4, 5]],
            ['text' => 'Éviter de travailler un sol détrempé pour ne pas le compacter et préserver sa structure.', 'months' => [1, 2, 11, 12]],
            ['text' => 'Installer des cultures engrais verts après les récoltes pour couvrir et enrichir le sol.', 'months' => [8, 9, 10, 11]],
        ];

        foreach ($fixtures as $item) {
            $advice = (new Advice())
                ->setText($item['text'])
                ->setMonths($item['months']);

            $manager->persist($advice);
        }

        $user = (new User())
            ->setLogin('user')
            ->setCity('Lyon')
            ->setPostalCode('69001')
            ->setRoles(['ROLE_USER']);
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password123'));
        $manager->persist($user);

        $admin = (new User())
            ->setLogin('admin')
            ->setCity('Paris')
            ->setPostalCode('75001')
            ->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin12345'));
        $manager->persist($admin);

        $manager->flush();
    }
}
