<?php

namespace App\File;

abstract class AbstractContainerAwareFile extends AbstractFile
{
    /**
     * @var object
     */
    protected $entity;

    /**
     * @var WsdlFile
     */
    protected $wsdlFile;

    /**
     * @var WsdlVersionFile
     */
    protected $wsdlVersionFile;

    /**
     * @var WsdlPackageFile
     */
    protected $wsdlPackageFile;

    public function __construct(
        $webDirectory,
        $targetDirectory,
        WsdlPackageFile $wsdlPackageFile,
        WsdlVersionFile $wsdlVersionFile,
        WsdlFile $wsdlFile
    ) {
        parent::__construct($webDirectory, $targetDirectory);
        $this->wsdlFile = $wsdlFile;
        $this->wsdlVersionFile = $wsdlVersionFile;
        $this->wsdlPackageFile = $wsdlPackageFile;
    }
}
