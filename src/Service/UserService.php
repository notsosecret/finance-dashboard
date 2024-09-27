<?php

namespace App\Service;
use App\Entity\Asset;
use App\Entity\User;
use App\Model\AssetTypeEnum;
use App\Repository\AssetRepository;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\UserInterface;

readonly class UserService {

    public function __construct(
        private Security        $security,
        private AssetRepository $assetRepository
    )
    {
    }

    public function getUser(): UserInterface|User
    {
        return $this->security->getUser();
    }

    public function getAssets()
    {
        return $this->assetRepository->findBy([
            'user' => $this->getUser()->getId()
        ]);
    }

    public function getAssetsValue(): int
    {
        $assetsValue = 0;
        foreach ($this->getAssets() as $asset) {
            $assetsValue += $asset->getValue();
        }
        return $assetsValue / 100;
    }

    public function getTimeSinceStart(): int
    {
        $startDate = $this->getUser()->getStartDate();
        $now = new \DateTime();
        // Get the difference between the two dates
        $interval = $now->diff($startDate);
        // Access the 'y' property to get the difference in years
        return $interval->y;
    }

    public function getWeightedAssetsGrowth(): float|int
    {
        $dividend = 0;
        $divisor = 0;
        foreach($this->getAssets() as $asset){
            $dividend += $this->matchAssetTypeToGrowth($asset) * $asset->getValue();
            $divisor += $asset->getValue();
        }
        if ($divisor == 0) { return 0; }
        return $dividend / $divisor;
    }

    public function getWeightedAssetsGrowthForSavingsRateAllocation(): float|int
    {
        $dividend = 0;
        $divisor = 0;
        foreach($this->getAssets() as $asset){
            $dividend += $this->matchAssetTypeToGrowth($asset) * $asset->getSavingsRateAllocation();
            $divisor += $asset->getSavingsRateAllocation();
        }
        if ($divisor == 0) { return 0; }
        return $dividend / $divisor;
    }

    public function getWeightedAssetsGrowthWithoutCash(): float|int
    {
        $dividend = 0;
        $divisor = 0;
        foreach($this->getAssets() as $asset){
            if($asset->getType() === AssetTypeEnum::CASH->value) {continue;}
            $dividend += $this->matchAssetTypeToGrowth($asset) * $asset->getValue();
            $divisor += $asset->getValue();
        }
        if ($divisor == 0) { return 0; }
        return $dividend / $divisor;
    }

    public function getTotalMonthlySavingsRateForAssets(): float|int
    {
        $monthlySavingsRate = $this->getUser()->getSavingsRate();
        $total = 0;

        foreach($this->getAssets() as $asset){
            $total += $asset->getSavingsRateAllocation() / 100 * $monthlySavingsRate;
        }
        return $total;
    }

    public function matchAssetTypeToGrowth(Asset $asset): float|int
    {
        if($asset->getGrowthRate()) {
            return $asset->getGrowthRate();
        }
        return match ($asset->getType()) {
            AssetTypeEnum::CASH->value => 0,
            AssetTypeEnum::BONDS->value => 2,
            AssetTypeEnum::COMMODITIES->value => 3,
            AssetTypeEnum::STOCKS->value => 8,
            default => 0,
        };
    }

    public function getOpportunityCosts($divisor = 1): float|int
    {
        return $this->getCashValue() * ($this->getWeightedAssetsGrowthWithoutCash() / 100 / $divisor);
    }

    public function getOpportunityCostsForYears($years = 1): float|int
    {
        $cash = $this->getCashValue();
        $growth = $this->getWeightedAssetsGrowthWithoutCash();
        return $cash * pow((1 + $growth / 100), $years);
    }

    public function getCashValue()
    {
        $cashValue = 0;
        foreach($this->getAssets() as $asset) {
            if($asset->getType() === AssetTypeEnum::CASH->value) {
                $cashValue += $asset->getValue();
            }
        }
        return $cashValue;
    }
}