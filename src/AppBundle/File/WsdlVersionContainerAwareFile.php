<?php
namespace AppBundle\File;

use AppBundle\Entity\WsdlVersion;

class WsdlVersionContainerAwareFile extends AbstractContainerAwareFile
{
    /**
     * @param WsdlVersion $version
     * @return WsdlVersionContainerAwareFile
     */
    public function setVersion(WsdlVersion $version)
    {
        $this->entity = $version;
        return $this;
    }
    public function getDir(WsdlVersion $version = null)
    {
        $version = empty($version) ? $this->entity : $version;
        return $this->getWsdlVersionFile()
            ->setWsdl($version)
            ->setWsdlFile($this->getWsdlFile()
            ->setWsdl($version->getWsdl()))
            ->getWsdlDir();
    }
}
