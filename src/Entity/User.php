<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column]
    private bool $isVerified = false;

    #[ORM\Column]
    private ?int $savingsRate = null;

    #[ORM\Column]
    private ?int $desiredIncome = null;

    #[ORM\Column]
    private ?int $salary = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $savingsRateAdjustmentRate = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $salaryAdjustmentRate = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $inflationAdjustmentRate = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $safeWithdrawalRate = null;

    /**
     * @var Collection<int, Asset>
     */
    #[ORM\OneToMany(targetEntity: Asset::class, mappedBy: 'user', cascade: ["persist"], orphanRemoval: true)]
    private Collection $asset;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $startDate = null;

    #[ORM\Column(nullable: true)]
    private ?bool $wizardCompleted = null;

    public function __construct()
    {
        $this->asset = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     *
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function setVerified(bool $isVerified): static
    {
        $this->isVerified = $isVerified;

        return $this;
    }

    public function getSavingsRate(): ?int
    {
        return $this->savingsRate;
    }

    public function setSavingsRate(int $savingsRate): static
    {
        $this->savingsRate = $savingsRate;

        return $this;
    }

    public function getDesiredIncome(): ?int
    {
        return $this->desiredIncome;
    }

    public function setDesiredIncome(int $desiredIncome): static
    {
        $this->desiredIncome = $desiredIncome;

        return $this;
    }

    public function getSalary(): ?int
    {
        return $this->salary;
    }

    public function setSalary(int $salary): static
    {
        $this->salary = $salary;

        return $this;
    }

    public function getSavingsRateAdjustmentRate(): ?string
    {
        return $this->savingsRateAdjustmentRate ?? 2.00;
    }

    public function setSavingsRateAdjustmentRate(string $savingsRateAdjustmentRate): static
    {
        $this->savingsRateAdjustmentRate = $savingsRateAdjustmentRate;

        return $this;
    }

    public function getSalaryAdjustmentRate(): ?string
    {
        return $this->salaryAdjustmentRate ?? 2.00;
    }

    public function setSalaryAdjustmentRate(string $salaryAdjustmentRate): static
    {
        $this->salaryAdjustmentRate = $salaryAdjustmentRate;

        return $this;
    }

    public function getInflationAdjustmentRate(): ?string
    {
        return $this->inflationAdjustmentRate ?? 2.00;
    }

    public function setInflationAdjustmentRate(?string $inflationAdjustmentRate): static
    {
        $this->inflationAdjustmentRate = $inflationAdjustmentRate;

        return $this;
    }

    public function getSafeWithdrawalRate(): ?string
    {
        return $this->safeWithdrawalRate ?? 3.5;
    }

    public function setSafeWithdrawalRate(?string $safeWithdrawalRate): static
    {
        $this->safeWithdrawalRate = $safeWithdrawalRate;

        return $this;
    }

    /**
     * @return Collection<int, Asset>
     */
    public function getAsset(): Collection
    {
        return $this->asset;
    }

    public function addAsset(Asset $asset): static
    {
        if (!$this->asset->contains($asset)) {
            $this->asset->add($asset);
            $asset->setUser($this);
        }

        return $this;
    }

    public function removeAsset(Asset $asset): static
    {
        if ($this->asset->removeElement($asset)) {
            // set the owning side to null (unless already changed)
            if ($asset->getUser() === $this) {
                $asset->setUser(null);
            }
        }

        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate ?: new \DateTime();
    }

    public function setStartDate(?\DateTimeInterface $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function isWizardCompleted(): ?bool
    {
        return $this->wizardCompleted;
    }

    public function setWizardCompleted(?bool $wizardCompleted): static
    {
        $this->wizardCompleted = $wizardCompleted;

        return $this;
    }
}
