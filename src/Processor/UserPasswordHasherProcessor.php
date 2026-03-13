<?php

namespace App\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

final class UserPasswordHasherProcessor implements ProcessorInterface
{
    public function __construct(
        // Doctrine persist processor fourni par API Platform (on lui délègue la persistance finale).
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private readonly ProcessorInterface $persistProcessor,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        // Garde-fou: ce processor ne traite que les entités User.
        if (!$data instanceof User) {
            return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
        }

        $plainPassword = $data->getPlainPassword();

        if (null !== $plainPassword && '' !== trim($plainPassword)) {
            // On ne persiste jamais le mot de passe en clair: hash -> password, puis nettoyage.
            $data->setPassword($this->passwordHasher->hashPassword($data, $plainPassword));
            $data->eraseCredentials();
        } elseif (null === $data->getPassword()) {
            // Cas création (ou update invalide) sans mot de passe disponible.
            throw new BadRequestHttpException('A password is required.');
        }

        // La persistance Doctrine reste gérée par le processor standard d'API Platform.
        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}
