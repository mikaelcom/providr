<?php
namespace AppBundle\EventListener;

use Doctrine\Bundle\DoctrineBundle\Registry;
use AppBundle\Repository\EntityRepository;
use AppBundle\File\AbstractContainerAwareFile;
use AppBundle\Exception\UndefinedPropertyException;
use AppBundle\Repository\WsdlPackageRepository;
use AppBundle\Repository\WsdlVersionRepository;
use AppBundle\Repository\WsdlRepository;

abstract class AbstractListener
{
    /**
     * @var Registry $registry
     */
    private $registry;
    /**
     * @var AbstractContainerAwareFile
     */
    private $file;
    /**
     * @param Registry $registry
     * @param AbstractContainerAwareFile $file
     */
    public function __construct(Registry $registry = null, AbstractContainerAwareFile $file = null)
    {
        $this->registry = $registry;
        $this->file = $file;
    }
    /**
     * @return AbstractContainerAwareFile
     */
    protected function getFile()
    {
        return $this->file;
    }
    /**
     * @return WsdlPackageRepository
     */
    protected function getPackageRepository()
    {
        return $this->getRepository('AppBundle:WsdlPackage');
    }
    /**
     * @return WsdlVersionRepository
     */
    protected function getVersionRepository()
    {
        return $this->getRepository('AppBundle:WsdlVersion');
    }
    /**
     * @return WsdlRepository
     */
    protected function getWsdlRepository()
    {
        return $this->getRepository('AppBundle:Wsdl');
    }
    /**
     * @return EntityRepository
     */
    protected function getRepository($name)
    {
        if (!isset($this->registry)) {
            throw new UndefinedPropertyException('You MUST inject as first parameter to this listener the @doctrine service');
        }
        return $this->registry->getRepository($name);
    }
}
