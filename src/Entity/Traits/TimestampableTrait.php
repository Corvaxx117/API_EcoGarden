<?php

namespace App\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;

// Ce trait fournit des propriétés et des méthodes pour gérer les timestamps de création et de mise à jour des entités.
// Il utilise des callbacks Doctrine pour initialiser et mettre à jour automatiquement les timestamps lors de la persistance et de la mise à jour des entités.
trait TimestampableTrait
{
    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    #[ORM\PrePersist] // Ce callback est appelé avant que l'entité ne soit persistée pour la première fois. Il initialise les timestamps.
    public function initializeTimestamps(): void
    {
        $now = new \DateTimeImmutable();
        $this->createdAt ??= $now;
        $this->updatedAt = $now;
    }

    #[ORM\PreUpdate] // Ce callback est appelé avant que l'entité ne soit mise à jour. Il met à jour le timestamp de mise à jour.
    public function refreshUpdatedAt(): void
    {
        $now = new \DateTimeImmutable();
        $this->createdAt ??= $now;
        $this->updatedAt = $now;
    }
}
