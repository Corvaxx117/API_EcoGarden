<?php

namespace App\Provider;

use ApiPlatform\Doctrine\Orm\Extension\QueryCollectionExtensionInterface;
use ApiPlatform\Doctrine\Orm\Extension\QueryResultCollectionExtensionInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGenerator;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\Advice;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

/**
 * Collection provider custom pour Advice:
 * - ajoute le filtre métier "month" en base (JSON_CONTAINS)
 * - laisse API Platform appliquer ses extensions Doctrine (filters, order, pagination)
 */
final class AdviceByMonthProvider implements ProviderInterface
{
    /**
     * ManagerRegistry permet de récupérer l'EntityManager associé à une entité.
     *
     * @param iterable<QueryCollectionExtensionInterface> $collectionExtensions
     * Toutes les extensions Doctrine de collection d'API Platform (filtres, tri, pagination...)
     * sont injectées automatiquement grâce au tag de service.
     */
    public function __construct(
        // Injecte le ManagerRegistry pour pouvoir récupérer l'EntityManager de l'entité Advice.
        private readonly ManagerRegistry $managerRegistry,
        // Injecte tous les services taggés "query_extension.collection" d'API Platform.
        #[AutowireIterator('api_platform.doctrine.orm.query_extension.collection')]
        private readonly iterable $collectionExtensions,
    ) {}

    /**
     * Point d'entrée appelé par API Platform pour les opérations GetCollection
     * configurées avec ce provider (ici /api/advices et /api/advices/{month}).
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): iterable
    {
        // 1) Détermine le mois métier à utiliser (URL ou mois courant).
        $month = $this->resolveMonth($operation, $uriVariables);

        // 2) Récupère l'EntityManager / repository Doctrine pour Advice.
        $manager = $this->managerRegistry->getManagerForClass(Advice::class);
        $repository = $manager->getRepository(Advice::class);

        // 3) Construit une requête Doctrine "retardée" (elle n'est pas exécutée ici).
        //    Alias "o" = objet racine (Advice).
        $queryBuilder = $repository->createQueryBuilder('o');

        // Générateur de noms unique utilisé par les extensions (joins/paramètres).
        $queryNameGenerator = new QueryNameGenerator();

        // 4) Ajoute le filtre métier "mois" directement en SQL.
        // Le mois est stocké en JSON (ex: [1,2,3]) dans la colonne o.months.
        // JSON_CONTAINS attend une valeur JSON valide: pour le mois 3, on passe "3" (JSON scalaire).
        $queryBuilder
            ->andWhere('JSON_CONTAINS(o.months, :monthJson) = 1')
            ->setParameter('monthJson', (string)$month);

        // 5) On repasse ensuite dans la pipeline Doctrine d'API Platform:
        // - SearchFilter
        // - OrderFilter
        // - PaginationExtension (retourne un paginator Hydra)
        // - autres extensions éventuelles (sécurité Doctrine, eager loading, etc.)
        foreach ($this->collectionExtensions as $extension) {
            $extension->applyToCollection($queryBuilder, $queryNameGenerator, Advice::class, $operation, $context);

            // Certaines extensions produisent directement le résultat final
            // (ex: pagination -> paginator Hydra). Dans ce cas, on retourne immédiatement.
            if (
                $extension instanceof QueryResultCollectionExtensionInterface
                && $extension->supportsResult(Advice::class, $operation, $context)
            ) {
                return $extension->getResult($queryBuilder, Advice::class, $operation, $context);
            }
        }

        // Fallback: si aucune extension ne produit un résultat, on exécute la requête Doctrine.
        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * Résout le mois à utiliser pour la requête:
     * - /api/advices       -> mois courant (via extraProperties)
     * - /api/advices/{month} -> mois fourni dans l'URL
     */
    private function resolveMonth(Operation $operation, array $uriVariables): int
    {
        // L'opération /api/advices a été configurée avec extraProperties['use_current_month'] = true.
        if (($operation->getExtraProperties()['use_current_month'] ?? false) === true) {
            return (int) (new \DateTimeImmutable())->format('n');
        }

        // L'opération /api/advices/{month} fournit "month" dans les variables d'URL.
        $month = (int) ($uriVariables['month'] ?? 0);

        // Double garde-fou (la route a déjà une regex 1..12, mais on sécurise aussi ici).
        if ($month < 1 || $month > 12) {
            throw new BadRequestHttpException('Le mois doit être un entier compris entre 1 et 12.');
        }

        return $month;
    }
}
