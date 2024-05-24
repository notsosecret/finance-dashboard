<?php

namespace App\Entity;

use App\Repository\UserRepository;
use App\Validator\UserExists;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $savingsRate = null;

    #[ORM\Column(length: 255)]
    private ?string $desiredIncome = null;

    #[ORM\Column(length: 255)]
    private ?string $currentSavings = null;

    #[ORM\Column(length: 255)]
    #[UserExists(mode: 'loose')]
    private ?string $identifier = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSavingsRate(): ?string
    {
        return $this->savingsRate;
    }

    public function setSavingsRate(string $savingsRate): static
    {
        $this->savingsRate = $savingsRate;

        return $this;
    }

    public function getDesiredIncome(): ?string
    {
        return $this->desiredIncome;
    }

    public function setDesiredIncome(string $desiredIncome): static
    {
        $this->desiredIncome = $desiredIncome;

        return $this;
    }

    public function getCurrentSavings(): ?string
    {
        return $this->currentSavings;
    }

    public function setCurrentSavings(string $currentSavings): static
    {
        $this->currentSavings = $currentSavings;

        return $this;
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(string $identifier): static
    {
        $this->identifier = $identifier;

        return $this;
    }
}
