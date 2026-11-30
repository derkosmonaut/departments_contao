<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Derkosmonaut\DepartmentsBundle\DepartmentsBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(DepartmentsBundle::class)
                ->setLoadAfter([ContaoCoreBundle::class]),
        ];
    }
}
