<?php
namespace AppBundle\File;

use AppBundle\Entity\WsdlPackage;
use Symfony\Component\Finder\Finder;

class WsdlPackageContainerAwareFile extends AbstractContainerAwareFile
{
    /**
     * @param WsdlVersion $version
     * @return WsdlVersionContainerAwareFile
     */
    public function setPackage(WsdlPackage $package)
    {
        $this->entity = $package;
        return $this;
    }
    public function getDir(WsdlPackage $package = null)
    {
        $package = empty($package) ? $this->entity : $package;
        return $this->getWsdlPackageFile()
            ->setPackage($package)
            ->setWsdlVersionFile($this->getWsdlVersionFile()
            ->setWsdl($package->getWsdlVersion())
            ->setWsdlFile($this->getWsdlFile()
            ->setWsdl($package->getWsdlVersion()
            ->getWsdl())))
            ->getPackageDir();
    }
    /**
     * @param string $from
     * @param WsdlPackage $package
     * @return \Symfony\Component\Finder\Finder|\Symfony\Component\Finder\SplFileInfo[]
     */
    public function getFiles($from = '', WsdlPackage $package = null)
    {
        return (new Finder())->in(sprintf('%s/%s', $this->getDir($package), $from))
            ->depth(0);
    }
}
