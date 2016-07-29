<?php
namespace AppBundle\File;

use AppBundle\Entity\WsdlVersion;

class WsdlVersionContainerAwareFile extends AbstractContainerAwareFile
{
    /**
     * @var WsdlVersionFile
     */
    protected $versionFile;
    /**
     * @param WsdlVersion $version
     */
    public function deleteVersion(WsdlVersion $version = null)
    {
        return $this->getVersionFile($version)->deleteVersion();
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\File\AbstractFile::getDir()
     */
    public function getDir(WsdlVersion $version = null)
    {
        return $this->getVersionFile($version)->getWsdlDir();
    }
    /**
     * @param WsdlVersion $version
     * @return WsdlVersionFile
     */
    public function getVersionFile(WsdlVersion $version = null)
    {
        if (!isset($this->packageFile) || $version instanceof WsdlVersion) {
            $version = empty($version) ? $this->entity : $version;
            $this->versionFile = $this->getWsdlVersionFile()
                ->setWsdl($version)
                ->setWsdlFile($this->getWsdlFile()
                ->setWsdl($version->getWsdl()));
        }
        return $this->versionFile;
    }
    /**
     * @param WsdlVersion $version
     * @return WsdlVersionContainerAwareFile
     */
    public function setVersion(WsdlVersion $version)
    {
        $this->entity = $version;
        return $this;
    }
}
