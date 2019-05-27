<?php

namespace App\File;

use App\Entity\Wsdl;

class WsdlContainerAwareFile extends AbstractContainerAwareFile
{
    /**
     * @param Wsdl $wsdl
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function deleteWsdl(Wsdl $wsdl = null)
    {
        return $this->getMyFile($wsdl)->deleteWsdl();
    }

    /**
     * {@inheritdoc}
     *
     * @see App\File\AbstractFile::getDir()
     */
    public function getDir(Wsdl $wsdl = null)
    {
        return $this->getFile($wsdl)->getWsdlDir();
    }

    /**
     * @param Wsdl $wsdl
     *
     * @return WsdlFile
     */
    public function getMyFile(Wsdl $wsdl = null)
    {
        return $this->wsdlFile->setWsdl($wsdl ?? $this->entity);
    }

    /**
     * @param Wsdl $wsdl
     *
     * @return WsdlContainerAwareFile
     */
    public function setWsdl(Wsdl $wsdl)
    {
        $this->entity = $wsdl;

        return $this;
    }
}
