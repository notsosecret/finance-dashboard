<?php

namespace App\Service;

use App\Entity\Asset;
use App\Entity\User;
use App\Model\AssetTypeEnum;
use App\Repository\AssetRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Cache\InvalidArgumentException;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Contracts\Cache\ItemInterface;

readonly class UserService
{
    public function __construct(
        private Security        $security,
        private AssetRepository $assetRepository,
        private EntityManagerInterface $entityManager
    ) {}

    public function getUser(): UserInterface|User
    {
        $user = $this->security->getUser();
        $this->updateLastSeen($user);
        return $user;
    }

    /**
     * @throws InvalidArgumentException
     */
    public function getAssets(): array
    {
        $cache = new FilesystemAdapter();
        $key = $this->generateUserCacheKey("assets");
        return $cache->get($key, function (ItemInterface $item): array {
            $item->expiresAfter(1);
            return $this->assetRepository->findBy(['user' => $this->getUser()->getId()]);
        });

    }

    public function getAssetsValue(): int
    {
        return $this->calculateTotalValue($this->getAssets()) / 100;
    }

    public function getTimeSinceStart(): int
    {
        return $this->calculateYearsSince($this->getUser()->getStartDate());
    }

    public function getWeightedAssetsGrowth(bool $overrideCashGrowthRate = false): float|int
    {
        return $this->calculateWeightedAssetsGrowthFor('value', false, $overrideCashGrowthRate);
    }

    public function getWeightedAssetsGrowthForSavingsRateAllocation(): float|int
    {
        return $this->calculateWeightedAssetsGrowthFor('savingsRateAllocation');
    }

    public function getWeightedAssetsGrowthWithoutCash(): float|int
    {
        return $this->calculateWeightedAssetsGrowthFor('value', true);
    }

    public function getTotalMonthlySavingsRateForAssets(): float|int
    {
        return $this->calculateMonthlySavingsRate($this->getUser()->getSavingsRate());
    }

    public function getOpportunityCosts($divisor = 1): float|int
    {
        return $this->getCashValue() * (8 / 100 / $divisor);
    }

    public function getCashValue(): int
    {
        return $this->calculateTotalValue($this->getCashAssets());
    }

    private function calculateTotalValue(array $assets): int
    {
        return array_reduce($assets, fn($carry, Asset $asset) => $carry + $asset->getValue(), 0);
    }

    private function getCashAssets(): array
    {
        return array_filter($this->getAssets(), fn(Asset $asset) => $asset->getType() === AssetTypeEnum::CASH->value);
    }

    private function calculateYearsSince(\DateTime $startDate): int
    {
        return (new \DateTime())->diff($startDate)->y;
    }

    private function calculateWeightedAssetsGrowthFor(string $type, bool $excludeCash = false, bool $overrideCashGrowthRate = false): float|int
    {
        $dividend = 0;
        $divisor = 0;

        foreach ($this->getAssets() as $asset) {
            if ($excludeCash && $asset->getType() === AssetTypeEnum::CASH->value) {
                continue;
            }
            $dividend += $this->matchAssetTypeToGrowth($asset, $overrideCashGrowthRate) * $asset->{'get' . ucfirst($type)}();
            $divisor += $asset->{'get' . ucfirst($type)}();
        }

        return $divisor > 0 ? $dividend / $divisor : 0;
    }

    private function calculateMonthlySavingsRate(float $monthlySavingsRate): float|int
    {
        return array_reduce($this->getAssets(), function ($total, Asset $asset) use ($monthlySavingsRate) {
            return $total + ($asset->getSavingsRateAllocation() / 100 * $monthlySavingsRate);
        }, 0);
    }

    public function matchAssetTypeToGrowth(Asset $asset, bool $overrideCashGrowthRate = false): float|int
    {
        if ($overrideCashGrowthRate && $asset->getType() === AssetTypeEnum::CASH->value) {
            return 8;
        }

        $growthRate = $asset->getGrowthRate();

        if ($growthRate !== null) {
            return $growthRate;
        }

        return match ($asset->getType()) {
            AssetTypeEnum::CASH->value => 0,
            AssetTypeEnum::BONDS->value => 2,
            AssetTypeEnum::COMMODITIES->value => 3,
            AssetTypeEnum::STOCKS->value => 8,
            default => 0,
        };
    }

    public function getAssetsForCalculation(bool $overrideCashGrowthRate = false): array
    {
        $assets = [];
        foreach ($this->getAssets() as $asset) {
            $assets[] = [
                'value' => $asset->getValue() / 100,
                'rate' => $this->matchAssetTypeToGrowth($asset, $overrideCashGrowthRate),
                'savingsRateAllocation' => $asset->getSavingsRateAllocation()];
        }
        return $assets;
    }

    public function generateUserCacheKey(string $key): string
    {
        return $key . "userId" . $this->getUser()->getId();
    }

    public function updateLastSeen(User $user): void
    {
        $updateIntervalSeconds = 60;

        $now = new DateTime();
        $lastSeen = $user->getLastSeen();
        if ($lastSeen) {
            $difference = $now->diff($lastSeen);
            $differenceSeconds = ($difference->days * 24 * 60 * 60) +
                ($difference->h * 60 * 60) +
                ($difference->i * 60) +
                $difference->s;
        }
        if (!isset($differenceSeconds) || $differenceSeconds > $updateIntervalSeconds) {
            $user->setLastSeen($now);
            $this->entityManager->persist($user);
            $this->entityManager->flush();
        }
    }
}
