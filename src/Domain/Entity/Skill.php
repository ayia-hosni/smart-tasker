<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'skills')]
class Skill
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private Uuid $id;

    #[ORM\Column(length: 100, unique: true)]
    private string $name;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $category;

    public function __construct(string $name, ?string $category = null)
    {
        $this->id       = Uuid::v7();
        $this->name     = $name;
        $this->category = $category;
    }

    public function getId(): Uuid { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getCategory(): ?string { return $this->category; }

    public function setName(string $name): void { $this->name = $name; }
    public function setCategory(?string $category): void { $this->category = $category; }
}
