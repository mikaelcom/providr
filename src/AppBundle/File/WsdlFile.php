<?php

namespace AppBundle\File;

use AppBundle\Entity\Wsdl;
use AppBundle\Exception\UndefinedPropertyException;

class WsdlFile extends AbstractFile implements WsdlFileInterface
{
    use Traits\WsdlFileable;
    /**
     * @throws IOException
     */
    public function deleteWsdl()
    {
        if (is_dir($this->getWsdlDir())) {
            $this->fs->remove($this->getWsdlDir());
        }
    }
    /**
     * @throws UndefinedPropertyException
     * @return string
     */
    public function getWsdlDir()
    {
        if (!$this->wsdl instanceof Wsdl) {
            throw new UndefinedPropertyException('The wsdl property must be properly set before any call');
        }
        return $this->getFullPath('%s/%d', array(
            $this->directory,
            $this->wsdl->getId(),
        ));
    }
    /**
     * @param Wsdl $wsdl
     * @return WsdlFile
     */
    public function setWsdl(Wsdl $wsdl)
    {
        $this->wsdl = $wsdl;
        return $this;
    }
}
