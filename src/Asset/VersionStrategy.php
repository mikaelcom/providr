<?php

declare(strict_types=1);

namespace App\Asset;

use Symfony\Component\Asset\VersionStrategy\VersionStrategyInterface;

final class VersionStrategy implements VersionStrategyInterface
{
    /**
     * @var string
     */
    private $productVersion;

    public function __construct(string $productVersion)
    {
        $this->productVersion = $productVersion;
    }

    public function applyVersion($path)
    {
        return sprintf('%s?%s', $path, $this->productVersion);
    }

    public function getVersion($path)
    {
        return $this->productVersion;
    }
}
