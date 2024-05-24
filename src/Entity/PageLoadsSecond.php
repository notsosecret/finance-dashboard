<?php

namespace App\Entity;

use App\Repository\PageLoadsSecondRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PageLoadsSecondRepository::class)]
class PageLoadsSecond
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $timestamp = null;

    #[ORM\Column(length: 255)]
    private ?string $luckyNumber = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTimestamp(): ?string
    {
        return $this->timestamp;
    }

    public function setTimestamp(string $timestamp): static
    {
        $this->timestamp = $timestamp;

        return $this;
    }

    public function getLuckyNumber(): ?string
    {
        return $this->luckyNumber;
    }

    public function setLuckyNumber(string $luckyNumber): static
    {
        $this->luckyNumber = $luckyNumber;

        return $this;
    }
}
