<?php
namespace AppBundle\File;

use AppBundle\Exception\UndefinedPropertyException;
use AppBundle\Entity\WsdlPackage;

class WsdlPackageFile extends AbstractFile
{
    const COUNT_FILES_CMD = "cd %dir% && find %folder% -type f -name *.php | wc -l;";
    const COUNT_FOLDERS_CMD = "cd %dir% && find %folder% -type d | wc -l;";
    const COUNT_LINES_CMD = "cd %dir% && find %folder% -type f -name *.php | xargs cat | wc -l;";
    const COUNT_SIZE_CMD = "cd %dir% && du -hs %folder% | wc -l;";
    /**
     * @var WsdlPackage
     */
    protected $package;
    /**
     * @var WsdlVersionFile
     */
    protected $wsdlVersionFile;
    /**
     * @param WsdlPackage $package
     * @return WsdlPackageFile
     */
    public function setPackage(WsdlPackage $package)
    {
        $this->package = $package;
        return $this;
    }
    /**
     * @param WsdlVersionFile $file
     * @return WsdlPackageFile
     */
    public function setWsdlVersionFile(WsdlVersionFile $file)
    {
        $this->wsdlVersionFile = $file;
        return $this;
    }
    public function getPackageDir()
    {
        if (! $this->package instanceof WsdlPackage) {
            throw new UndefinedPropertyException('The package property must be properly set before any call');
        }
        if (! $this->wsdlVersionFile instanceof WsdlVersionFile) {
            throw new UndefinedPropertyException('The wsdlVersionFile property must be properly set before any call');
        }
        return sprintf('%s/%s/%d', $this->wsdlVersionFile->getWsdlDir(), $this->directory, $this->package->getId());
    }
}
