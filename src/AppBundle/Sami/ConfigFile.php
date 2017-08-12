<?php

namespace AppBundle\Sami;

use AppBundle\File\WsdlPackageFile;
use WsdlToPhp\PhpGenerator\Component\PhpFile;

class ConfigFile extends PhpFile
{
    /**
     * @param WsdlPackageFile $packageFile
     */
    public function __construct(WsdlPackageFile $packageFile)
    {
        parent::__construct(basename($packageFile->getSamiPath()));
        $this->populateFile($packageFile);
    }
    /**
     * Takes care of populating the file with the required lines
     * @param WsdlPackageFile $packageFile
     * @return void
     */
    protected function populateFile(WsdlPackageFile $packageFile)
    {
        $mainElement = $this->addUse('\Sami\Sami')->getMainElement();
        $mainElement->addChild(sprintf('return new Sami(\'%s\', [', $packageFile->getFilePath('src')));
        $mainElement->addChild($mainElement->getIndentedString(sprintf('\'title\' => \'%s Documentation\',', $packageFile->getPackage()->displayName()), 1));
        $mainElement->addChild($mainElement->getIndentedString(sprintf('\'build_dir\' => \'%s\',', $packageFile->getDocDir()), 1));
        $mainElement->addChild($mainElement->getIndentedString(sprintf('\'cache_dir\' => \'/tmp/sami/package-%s\',', $packageFile->getPackage()->getId()), 1));
        $mainElement->addChild($mainElement->getIndentedString('\'default_opened_level\' => 0,', 1));
        $mainElement->addChild($mainElement->getIndentedString('\'theme\' => \'providr\',', 1));
        $mainElement->addChild($mainElement->getIndentedString(sprintf('\'template_dirs\' => [\'%s\'],', realpath(__DIR__ . '/../Resources/sami/theme/')), 1));
        $mainElement->addChild(']);');
    }
}
