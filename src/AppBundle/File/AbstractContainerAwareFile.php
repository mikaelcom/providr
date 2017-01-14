<?php

namespace AppBundle\File;

use Symfony\Component\DependencyInjection\Container;

abstract class AbstractContainerAwareFile extends AbstractFile
{
    /**
     * @var Container
     */
    protected $container;
    /**
     * @var object
     */
    protected $entity;
    /**
     * @param Container $container
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
    }
    /**
     * @return WsdlPackageFile
     */
    public function getWsdlPackageFile()
    {
        return $this->container->get('providr.basic_wsdl_package_file');
    }
    /**
     * @return WsdlVersionFile
     */
    public function getWsdlVersionFile()
    {
        return $this->container->get('providr.basic_wsdl_version_file');
    }
    /**
     * @return WsdlFile
     */
    public function getWsdlFile()
    {
        return $this->container->get('providr.basic_wsdl_file');
    }
}
