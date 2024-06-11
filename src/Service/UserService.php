<?php

namespace App\Service;
use App\Entity\User;
use App\Repository\AssetRepository;
use Symfony\Bundle\SecurityBundle\Security;

readonly class UserService {

    public function __construct(
        private Security $security,
        private AssetRepository $assetRepository
    )
    {
    }

    public function getUser(): User {
        return $this->security->getUser();
    }

    public function getAssetsValue(): int
    {
        $assets = $this->assetRepository->findBy([
            'user' => $this->security->getUser()->getId()
        ]);

        $assetsValue = 0;
        foreach ($assets as $asset) {
            $assetsValue += $asset->getValue();
        }
        return $assetsValue / 100;
    }
}