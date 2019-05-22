<?php

namespace App\File;

use App\Entity\WsdlVersion;
use App\Exception\UndefinedPropertyException;

class WsdlVersionFile extends AbstractFile
{
    use Traits\WsdlFileable;
    /**
     * @var WsdlFile
     */
    protected $wsdlFile;

    public function __construct($webDirectory, $wsdlVersionsDirectory)
    {
        parent::__construct($webDirectory, $wsdlVersionsDirectory);
    }

    /**
     * @throws UndefinedPropertyException
     */
    public function deleteVersion()
    {
        if (is_dir($this->getWsdlDir())) {
            $this->fs->remove($this->getWsdlDir());
        }
    }

    /**
     * @throws UndefinedPropertyException
     *
     * @return string
     */
    public function getWsdlDir()
    {
        if (!$this->wsdl instanceof WsdlVersion) {
            throw new UndefinedPropertyException('The wsdl property must be properly set before any call');
        }
        if (!$this->wsdlFile instanceof WsdlFile) {
            throw new UndefinedPropertyException('The wsdlFile property must be properly set before any call');
        }

        return sprintf('%s/%s/%d', $this->wsdlFile->getWsdlDir(), $this->directory, $this->wsdl->getId());
    }

    /**
     * @param WsdlVersion $version
     *
     * @return WsdlVersionFile
     */
    public function setWsdl(WsdlVersion $version)
    {
        $this->wsdl = $version;

        return $this;
    }

    /**
     * @param WsdlFile $file
     *
     * @return WsdlVersionFile
     */
    public function setWsdlFile(WsdlFile $file)
    {
        $this->wsdlFile = $file;

        return $this;
    }
}
