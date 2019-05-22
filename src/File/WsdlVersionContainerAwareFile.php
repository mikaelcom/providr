<?php

namespace App\File;

use App\Entity\WsdlVersion;

class WsdlVersionContainerAwareFile extends AbstractContainerAwareFile
{
    /**
     * @param WsdlVersion $version
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function deleteVersion(WsdlVersion $version = null)
    {
        return $this->getVersionFile($version)->deleteVersion();
    }

    /**
     * {@inheritdoc}
     *
     * @see App\File\AbstractFile::getDir()
     */
    public function getDir(WsdlVersion $version = null)
    {
        return $this->getVersionFile($version)->getWsdlDir();
    }

    /**
     * @param WsdlVersion $version
     *
     * @return WsdlVersionFile
     */
    public function getVersionFile(WsdlVersion $version = null)
    {
        return $this->wsdlVersionFile
            ->setWsdl($version ?? $this->entity)
            ->setWsdlFile(
                $this->wsdlFile
                ->setWsdl(($version ?? $this->entity)->getWsdl())
            );
    }

    /**
     * @param WsdlVersion $version
     *
     * @return WsdlVersionContainerAwareFile
     */
    public function setVersion(WsdlVersion $version)
    {
        $this->entity = $version;

        return $this;
    }
}
