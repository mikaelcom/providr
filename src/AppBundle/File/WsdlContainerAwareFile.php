<?php
namespace AppBundle\File;

use AppBundle\Entity\Wsdl;

class WsdlContainerAwareFile extends AbstractContainerAwareFile
{
    /**
     * @param Wsdl $version
     * @return WsdlContainerAwareFile
     */
    public function setWsdl(Wsdl $wsdl)
    {
        $this->entity = $wsdl;
        return $this;
    }
    public function getDir(Wsdl $wsdl = null)
    {
        $wsdl = empty($wsdl) ? $this->entity : $wsdl;
        return $this->getWsdlFile()
            ->setWsdl($wsdl)
            ->getWsdlDir();
    }
}
