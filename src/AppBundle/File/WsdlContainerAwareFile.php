<?php

namespace AppBundle\File;

use AppBundle\Entity\Wsdl;

class WsdlContainerAwareFile extends AbstractContainerAwareFile
{
    /**
     * @var WsdlFile
     */
    protected $wsdlFile;
    /**
     * @param Wsdl $wsdl
     */
    public function deleteWsdl(Wsdl $wsdl = null)
    {
        return $this->getMyFile($wsdl)->deleteWsdl();
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\File\AbstractFile::getDir()
     */
    public function getDir(Wsdl $wsdl = null)
    {
        return $this->getFile($wsdl)->getWsdlDir();
    }
    /**
     * @param Wsdl $wsdl
     * @return WsdlFile
     */
    public function getMyFile(Wsdl $wsdl = null)
    {
        if (!isset($this->wsdlFile) || $wsdl instanceof Wsdl) {
            $wsdl = empty($wsdl) ? $this->entity : $wsdl;
            $this->wsdlFile = $this->getWsdlFile()->setWsdl($wsdl);
        }
        return $this->wsdlFile;
    }
    /**
     * @param Wsdl $version
     * @return WsdlContainerAwareFile
     */
    public function setWsdl(Wsdl $wsdl)
    {
        $this->entity = $wsdl;
        return $this;
    }
}
