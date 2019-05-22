<?php

namespace App\Sami;

use App\File\WsdlPackageFile;
use WsdlToPhp\PhpGenerator\Component\PhpFile;

class ConfigFile extends PhpFile
{
    public function __construct(WsdlPackageFile $packageFile, string $samiThemePath)
    {
        parent::__construct(basename($packageFile->getSamiPath()));
        $this->populateFile($packageFile, $samiThemePath);
    }

    protected function populateFile(WsdlPackageFile $packageFile, string $samiThemePath)
    {
        $mainElement = $this->addUse('\Sami\Sami')->getMainElement();
        $mainElement->addChild(sprintf('return new Sami(\'%s\', [', $packageFile->getFilePath('src')));
        $mainElement->addChild($mainElement->getIndentedString(sprintf('\'title\' => \'%s Documentation\',', $packageFile->getPackage()->displayName()), 1));
        $mainElement->addChild($mainElement->getIndentedString(sprintf('\'build_dir\' => \'%s\',', $packageFile->getDocDir()), 1));
        $mainElement->addChild($mainElement->getIndentedString(sprintf('\'cache_dir\' => \'/tmp/sami/package-%s\',', $packageFile->getPackage()->getId()), 1));
        $mainElement->addChild($mainElement->getIndentedString('\'default_opened_level\' => 0,', 1));
        $mainElement->addChild($mainElement->getIndentedString('\'theme\' => \'providr\',', 1));
        $mainElement->addChild($mainElement->getIndentedString(sprintf('\'template_dirs\' => [\'%s\'],', $samiThemePath), 1));
        $mainElement->addChild(']);');
    }
}
