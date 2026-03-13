<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use App\Entity\Traits\TimestampableTrait;
use App\Processor\UserPasswordHasherProcessor;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'User',
    normalizationContext: ['groups' => ['user:read']],
    denormalizationContext: ['groups' => ['user:write']],
    operations: [
        new Post(
            uriTemplate: '/user',
            processor: UserPasswordHasherProcessor::class, // Utilise un processor pour hasher le mot de passe avant de persister l'utilisateur
            security: "is_granted('PUBLIC_ACCESS')", // Permet à tout le monde d'accéder à cette opération pour s'inscrire
            denormalizationContext: ['groups' => ['user:register']], // Utilise un groupe de validation spécifique pour la création d'utilisateur
            normalizationContext: ['groups' => ['user:read']], // Après création, on peut lire les données de l'utilisateur avec le groupe de lecture standard
            validationContext: ['groups' => ['Default', 'user:create']] // Utilise un groupe de validation spécifique pour la création d'utilisateur
        ),
        new Get(
            uriTemplate: '/user/{id}',
            security: "is_granted('ROLE_ADMIN')",
            openapi: new OpenApiOperation(security: [['JWT' => []]])
        ),
        new Put(
            uriTemplate: '/user/{id}',
            security: "is_granted('ROLE_ADMIN')",
            openapi: new OpenApiOperation(security: [['JWT' => []]]),
            processor: UserPasswordHasherProcessor::class,
            denormalizationContext: ['groups' => ['user:admin:update']],
            normalizationContext: ['groups' => ['user:read']],
            validationContext: ['groups' => ['Default', 'user:update']]
        ),
        new Delete(
            uriTemplate: '/user/{id}',
            security: "is_granted('ROLE_ADMIN')",
            openapi: new OpenApiOperation(security: [['JWT' => []]])
        ),
    ]
)]
#[ORM\Entity]
#[ORM\Table(name: 'users')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['login'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['user:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 180)]
    #[Groups(['user:read', 'user:register', 'user:admin:update'])]
    private ?string $login = null;

    #[ORM\Column]
    private ?string $password = null;

    /**
     * @var list<string>
     */
    #[ORM\Column(type: 'json')]
    #[Groups(['user:read', 'user:admin:update'])]
    private array $roles = ['ROLE_USER'];

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    #[Groups(['user:read', 'user:register', 'user:admin:update'])]
    private ?string $city = null;

    #[ORM\Column(length: 10, nullable: true)]
    #[Assert\Length(max: 10)]
    #[Assert\Regex(pattern: '/^\d{5}$/', message: 'Le code postal doit comporter 5 chiffres.')]
    #[Groups(['user:read', 'user:register', 'user:admin:update'])]
    private ?string $postalCode = null;

    #[Assert\NotBlank(groups: ['user:create'])]
    #[Assert\Length(min: 8, max: 255, groups: ['user:create', 'user:update'])]
    #[Groups(['user:register', 'user:admin:update'])]
    #[ApiProperty(writable: true, readable: false)]
    private ?string $plainPassword = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(string $login): static
    {
        $this->login = trim($login);

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        return array_values(array_unique($roles));
    }

    /**
     * Permet de définir les rôles de l'utilisateur. 
     * Les rôles sont normalisés pour être des chaînes uniques. Si aucun rôle n'est fourni, 'ROLE_USER' est attribué par défaut.
     * @param array<int, string> $roles
     */
    public function setRoles(array $roles): static
    {
        $normalized = array_values(array_unique(array_map('strval', $roles)));
        $this->roles = $normalized === [] ? ['ROLE_USER'] : $normalized;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = trim($city);

        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(?string $postalCode): static
    {
        $this->postalCode = null !== $postalCode ? trim($postalCode) : null;

        return $this;
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(?string $plainPassword): static
    {
        $this->plainPassword = $plainPassword;

        return $this;
    }

    public function eraseCredentials(): void
    {
        $this->plainPassword = null;
    }

    public function getUserIdentifier(): string
    {
        return $this->login ?? '';
    }
}
