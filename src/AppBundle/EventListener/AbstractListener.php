<?php

namespace AppBundle\EventListener;

use Doctrine\Bundle\DoctrineBundle\Registry;
use AppBundle\Repository\EntityRepository;
use AppBundle\File\AbstractContainerAwareFile;
use AppBundle\Exception\UndefinedPropertyException;
use AppBundle\Repository\WsdlPackageRepository;
use AppBundle\Repository\WsdlVersionRepository;
use AppBundle\Repository\WsdlRepository;
use AppBundle\Repository\UserRepository;
use AppBundle\Email\Emailer;
use AppBundle\Email\UserEmailer;
use AppBundle\Ping\Pingomatic;
use AppBundle\Repository\InvoiceRepository;
use AppBundle\Elastic\Type;
use Monolog\Logger;
use Symfony\Component\DependencyInjection\Container;

abstract class AbstractListener
{
    /**
     * @var Container $container
     */
    private $container;
    /**
     * @var AbstractContainerAwareFile $file
     */
    private $file;
    /**
     * @var Registry $registry
     */
    private $registry;
    /**
     * @param Container $container
     * @param AbstractContainerAwareFile $file
     */
    public function __construct(Container $container = null, AbstractContainerAwareFile $file = null)
    {
        $this->container = $container;
        $this->registry = $container->get('doctrine');
        $this->file = $file;
    }
    /**
     * @return InvoiceRepository
     */
    protected function getInvoiceRepository()
    {
        return $this->getRepository('AppBundle:Invoice');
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
     * @return UserRepository
     */
    protected function getUserRepository()
    {
        return $this->getRepository('AppBundle:User');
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
    /**
     * @param Object|array $entity
     */
    protected function persistAndFlush($entity)
    {
        $em = $this->registry->getManager();
        $entities = [];
        if (is_array($entity)) {
            $entities = $entity;
        } else {
            $entities = [$entity];
        }
        foreach ($entities as $entity) {
            $em->persist($entity);
        }
        $em->flush();
    }
    /**
     * @return Emailer
     */
    protected function getEmailer()
    {
        return $this->container->get('providr.emailer');
    }
    /**
     * @return UserEmailer
     */
    protected function getUserEmailer()
    {
        return $this->container->get('providr.user_emailer');
    }
    /**
     * @return Pingomatic
     */
    protected function getPingomatic()
    {
        return $this->container->get('providr.pingomatic');
    }
    /**
     * @return boolean
     */
    protected function isDev()
    {
        return $this->container->get('kernel')->getEnvironment() === 'dev';
    }
    /**
     * @return boolean
     */
    protected function isProd()
    {
        return $this->container->get('kernel')->getEnvironment() === 'prod';
    }
    /**
     * @return Registry
     */
    protected function getDoctrine()
    {
        return $this->container->get('doctrine');
    }
    /**
     * @return Logger
     */
    protected function getLogger()
    {
        return $this->container->get('logger');
    }
    /**
     * @param string $name
     * @param string $event
     */
    protected function dispatchEvent($name, $event)
    {
        return $this->container->get('event_dispatcher')->dispatch($name, $event);
    }
}
