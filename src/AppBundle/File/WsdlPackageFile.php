<?php
namespace AppBundle\File;

use AppBundle\Exception\UndefinedPropertyException;
use AppBundle\Entity\WsdlPackage;

class WsdlPackageFile extends AbstractFile
{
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
        if (!$this->package instanceof WsdlPackage) {
            throw new UndefinedPropertyException('The package property must be properly set before any call');
        }
        if (!$this->wsdlVersionFile instanceof WsdlVersionFile) {
            throw new UndefinedPropertyException('The wsdlVersionFile property must be properly set before any call');
        }
        return sprintf('%s/%s/%d', $this->wsdlVersionFile->getWsdlDir(), $this->directory, $this->package->getId());
    }
    /**
     * @return int
     */
    public function getPackageFilesCount()
    {
        return $this->countFiles($this->getPackageDir(), 'src');
    }
    /**
     * @return int
     */
    public function getPackageLinesCount()
    {
        return $this->countLines($this->getPackageDir(), 'src');
    }
    /**
     * @return int
     */
    public function getPackageFoldersCount()
    {
        return $this->countFolders($this->getPackageDir(), 'src');
    }
    /**
     * @return int
     */
    public function getPackageSize()
    {
        return $this->getSize($this->getPackageDir(), 'src');
    }
}
