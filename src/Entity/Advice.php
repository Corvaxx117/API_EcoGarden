<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use ApiPlatform\OpenApi\Model\Parameter as OpenApiParameter;
use App\Entity\Traits\TimestampableTrait;
use App\Provider\AdviceByMonthProvider;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'Advice', // Nom court pour les ressources de type Advice
    normalizationContext: ['groups' => ['advice:read']],
    denormalizationContext: ['groups' => ['advice:write']],
    operations: [
        new GetCollection(
            uriTemplate: '/advices',
            provider: AdviceByMonthProvider::class,
            security: "is_granted('ROLE_USER')",
            openapi: new OpenApiOperation(security: [['JWT' => []]]),
            extraProperties: ['use_current_month' => true]
        ),
        new GetCollection(
            uriTemplate: '/advices/{month}',
            uriVariables: [
                'month' => new Link(
                    parameterName: 'month',
                    openApi: new OpenApiParameter(
                        name: 'month',
                        in: 'path',
                        description: 'Month number (1-12)',
                        required: true
                    ),
                    schema: ['type' => 'integer', 'minimum' => 1, 'maximum' => 12],
                    required: true
                ),
            ],
            provider: AdviceByMonthProvider::class,
            security: "is_granted('ROLE_USER')",
            openapi: new OpenApiOperation(security: [['JWT' => []]]),
            requirements: ['month' => '^(?:[1-9]|1[0-2])$'], // Validation du mois dans l'URI (1-12)
            name: 'get_advices_by_month' // Nom de l'opération pour la différencier dans la documentation
        ),
        new Post(
            uriTemplate: '/advices',
            security: "is_granted('ROLE_ADMIN')",
            openapi: new OpenApiOperation(security: [['JWT' => []]]),
        ),
        new Put(
            uriTemplate: '/advices/{id}',
            requirements: ['id' => '\d+'],
            security: "is_granted('ROLE_ADMIN')",
            openapi: new OpenApiOperation(security: [['JWT' => []]]),
        ),
        new Delete(
            uriTemplate: '/advices/{id}',
            requirements: ['id' => '\d+'],
            security: "is_granted('ROLE_ADMIN')",
            openapi: new OpenApiOperation(security: [['JWT' => []]])
        ),
    ]
)]
#[ApiFilter(SearchFilter::class, properties: ['text' => 'partial'])] // Permet de rechercher des conseils par texte partiel
#[ApiFilter(OrderFilter::class, properties: ['createdAt', 'updatedAt', 'id'])] // Permet de trier les conseils par date de création, date de mise à jour ou ID
#[ORM\Entity]
#[ORM\Table(name: 'advices')]
#[ORM\HasLifecycleCallbacks]  // Permet d'utiliser les callbacks pour gérer les timestamps
class Advice
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['advice:read'])]
    private ?int $id = null;

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 5000)]
    #[Groups(['advice:read', 'advice:write'])]
    private ?string $text = null;

    /** @var list<int> */
    #[ORM\Column(type: 'json')]
    #[Assert\NotNull]
    #[Assert\Count(min: 1, minMessage: 'Au moins un mois est requis.')]
    #[Assert\All([
        new Assert\Type('integer'),
        new Assert\Range(min: 1, max: 12),
    ])]
    #[Groups(['advice:read', 'advice:write'])]
    private array $months = [];

    #[Groups(['advice:read'])]
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(string $text): static
    {
        $this->text = trim($text);

        return $this;
    }

    /**
     * @return list<int>
     */
    public function getMonths(): array
    {
        return $this->months;
    }

    /**
     * Permet de définir les mois associés à ce conseil. Les mois sont normalisés pour être des entiers uniques et triés.
     * @param array<int, int|string> $months
     */
    public function setMonths(array $months): static
    {
        $normalized = array_map(static fn(int|string $month): int => (int) $month, $months);
        $normalized = array_values(array_unique($normalized));
        sort($normalized);

        $this->months = $normalized;

        return $this;
    }
}
