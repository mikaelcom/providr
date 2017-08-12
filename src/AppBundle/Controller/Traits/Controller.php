<?php

namespace AppBundle\Controller\Traits;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use AppBundle\Repository\WsdlRepository;
use AppBundle\Repository\WsdlVersionRepository;
use AppBundle\Repository\WsdlPackageRepository;
use AppBundle\File\WsdlPackageContainerAwareFile;
use AppBundle\File\WsdlVersionContainerAwareFile;
use AppBundle\File\WsdlContainerAwareFile;
use AppBundle\Entity\User;
use AppBundle\Repository\VoteRepository;
use AppBundle\ClassInspector\Inspector;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Form\DataToStructMapper;
use AppBundle\ServiceType\ServiceCaller;

trait Controller
{
    /**
     * Used to pass some default parameters
     * @param string $view
     * @param array $parameters
     * @param Response $response
     */
    public function render($view, array $parameters = [], Response $response = null)
    {
        $parameters['_route'] = $this->get('request_stack')->getCurrentRequest()->get('_route');
        $parameters['_upperClass'] = static::getUpperCssClass();
        $parameters['_upperID'] = static::getUpperID();
        $parameters['_bodyClass'] = static::getBodyCssClass();
        $parameters['_ctrl'] = $this;
        $parameters['_currentDate'] = new \DateTime();
        if ($this->getUser() instanceof User) {
            $parameters['_currentUserID'] = $this->getUser()->getId();
            $parameters['currentUser'] = $this->getUser();
        }
        return parent::render($view, $parameters, $response);
    }
    /**
     * @param string $filepath
     * @return BinaryFileResponse
     */
    public function sendDownload($filepath)
    {
        return (new BinaryFileResponse($filepath))->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT);
    }
    /**
     * @param string $filepath
     * @return BinaryFileResponse
     */
    public function renderRaw($filepath)
    {
        return (new BinaryFileResponse($filepath))->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE);
    }
    /**
     * Default body class
     * @return string
     */
    public static function getBodyCssClass()
    {
        return 'controller';
    }
    /**
     * Default upper class
     * @return string
     */
    public static function getUpperCssClass()
    {
        return 'upper';
    }
    /**
     * Default upper ID
     * @return string
     */
    public static function getUpperID()
    {
        return 'wrap';
    }
    /**
     * @return WsdlRepository
     */
    public function getWsdlRepository()
    {
        return $this->getDoctrine()->getRepository('AppBundle:Wsdl');
    }
    /**
     * @return WsdlVersionRepository
     */
    public function getWsdlVersionRepository()
    {
        return $this->getDoctrine()->getRepository('AppBundle:WsdlVersion');
    }
    /**
     * @return WsdlPackageRepository
     */
    public function getWsdlPackageRepository()
    {
        return $this->getDoctrine()->getRepository('AppBundle:WsdlPackage');
    }
    /**
     * @return VoteRepository
     */
    public function getVoteRepository()
    {
        return $this->getDoctrine()->getRepository('AppBundle:Vote');
    }
    /**
     * @return WsdlPackageContainerAwareFile
     */
    public function getWsdlPackageFile(WsdlPackage $wsdlPackage = null)
    {
        /** @var WsdlPackageContainerAwareFile $file */
        $file = $this->get('providr.wsdl_package_file');
        if (isset($wsdlPackage)) {
            $file->setPackage($wsdlPackage);
        }
        return $file;
    }
    /**
     * @return WsdlVersionContainerAwareFile
     */
    public function getWsdlVersionFile()
    {
        return $this->get('providr.wsdl_version_file');
    }
    /**
     * @return WsdlContainerAwareFile
     */
    public function getWsdlFile()
    {
        return $this->get('providr.wsdl_file');
    }
    /**
     * @return Inspector
     */
    public function getPackageInspector(WsdlPackage $wsdlPackage = null)
    {
        /** @var Inspector $packageInspector */
        $packageInspector = $this->get('providr.package_inspector');
        if (isset($wsdlPackage)) {
            $packageInspector->setWsdlPackage($wsdlPackage);
        }
        return $packageInspector;
    }
    /**
     * @return DataToStructMapper
     */
    public function getDataToStructMapper()
    {
        return $this->get('providr.package_data_mapper');
    }
    /**
     * @return ServiceCaller
     */
    public function gePackageCaller()
    {
        return $this->get('providr.package_caller');
    }
    /**
     * @param Object|array $entity
     */
    protected function persistAndFlush($entity)
    {
        $em = $this->getDoctrine()->getManager();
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
     * @param string $name
     * @param string $event
     */
    protected function dispatchEvent($name, $event)
    {
        return $this->get('event_dispatcher')->dispatch($name, $event);
    }
}
