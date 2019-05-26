<?php

namespace App\Controller\Traits;

use App\Entity\Vote;
use App\Entity\Wsdl;
use App\Entity\WsdlVersion;
use App\Form\StructFieldGenerator;
use DateTime;
use Doctrine\Common\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\EventDispatcher\Event;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use App\Repository\WsdlRepository;
use App\Repository\WsdlVersionRepository;
use App\Repository\WsdlPackageRepository;
use App\File\WsdlPackageContainerAwareFile;
use App\File\WsdlVersionContainerAwareFile;
use App\File\WsdlContainerAwareFile;
use App\Entity\User;
use App\Repository\VoteRepository;
use App\ClassInspector\Inspector;
use App\Entity\WsdlPackage;
use App\Form\DataToStructMapper;
use App\ServiceType\ServiceCaller;

trait Controller
{
    /**
     * @var PaginatorInterface
     */
    protected $paginator;

    /**
     * @var RequestStack
     */
    protected $stack;

    /**
     * @var WsdlPackageContainerAwareFile
     */
    protected $wsdlPackageFile;

    /**
     * @var WsdlVersionContainerAwareFile
     */
    protected $wsdlVersionFile;

    /**
     * @var WsdlContainerAwareFile
     */
    protected $wsdlFile;

    /**
     * @var Inspector
     */
    protected $inspector;

    /**
     * @var DataToStructMapper
     */
    protected $dataToStructMapper;

    /**
     * @var ServiceCaller
     */
    protected $serviceCaller;

    /**
     * @var EventDispatcherInterface
     */
    protected $eventDispatcher;

    /**
     * @var StructFieldGenerator
     */
    protected $structFieldGenerator;

    /**
     * @var ManagerRegistry
     */
    protected $registry;

    public function __construct(
        ?PaginatorInterface $paginator,
        ?RequestStack $stack,
        ?WsdlPackageContainerAwareFile $wsdlPackageFile,
        ?WsdlVersionContainerAwareFile $wsdlVersionFile,
        ?WsdlContainerAwareFile $wsdlFile,
        ?Inspector $inspector,
        ?DataToStructMapper $dataToStructMapper,
        ?ServiceCaller $serviceCaller,
        ?EventDispatcherInterface $eventDispatcher,
        ?StructFieldGenerator $structFieldGenerator,
        ?ManagerRegistry $registry
    ) {
        $this->paginator = $paginator;
        $this->stack = $stack;
        $this->wsdlPackageFile = $wsdlPackageFile;
        $this->wsdlVersionFile = $wsdlVersionFile;
        $this->wsdlFile = $wsdlFile;
        $this->inspector = $inspector;
        $this->dataToStructMapper = $dataToStructMapper;
        $this->serviceCaller = $serviceCaller;
        $this->eventDispatcher = $eventDispatcher;
        $this->structFieldGenerator = $structFieldGenerator;
        $this->registry = $registry;
    }

    /**
     * Used to pass some default parameters.
     *
     * @param string   $view
     * @param array    $parameters
     * @param Response $response
     *
     * @return Response
     *
     * @throws \Exception
     */
    public function render(string $view, array $parameters = [], ?Response $response = null): Response
    {
        $parameters['_route'] = $this->stack->getCurrentRequest()->get('_route');
        $parameters['_upperClass'] = static::getUpperCssClass();
        $parameters['_upperID'] = static::getUpperID();
        $parameters['_bodyClass'] = static::getBodyCssClass();
        $parameters['_ctrl'] = $this;
        $parameters['_currentDate'] = new DateTime();
        if ($this->getUser() instanceof User) {
            $parameters['_currentUserID'] = $this->getUser()->getId();
            $parameters['currentUser'] = $this->getUser();
        }

        return parent::render($view, $parameters, $response);
    }

    /**
     * @param string $filepath
     *
     * @return BinaryFileResponse
     */
    public function sendDownload($filepath)
    {
        return (new BinaryFileResponse($filepath))->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT);
    }

    /**
     * @param string $filepath
     *
     * @return BinaryFileResponse
     */
    public function renderRaw($filepath)
    {
        return (new BinaryFileResponse($filepath))->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE);
    }

    /**
     * Default body class.
     *
     * @return string
     */
    public static function getBodyCssClass()
    {
        return 'controller';
    }

    /**
     * Default upper class.
     *
     * @return string
     */
    public static function getUpperCssClass()
    {
        return 'upper';
    }

    /**
     * Default upper ID.
     *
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
        return $this->registry->getRepository(Wsdl::class);
    }

    /**
     * @return WsdlVersionRepository
     */
    public function getWsdlVersionRepository()
    {
        return $this->registry->getRepository(WsdlVersion::class);
    }

    /**
     * @return WsdlPackageRepository
     */
    public function getWsdlPackageRepository()
    {
        return $this->registry->getRepository(WsdlPackage::class);
    }

    /**
     * @return VoteRepository
     */
    public function getVoteRepository()
    {
        return $this->registry->getRepository(Vote::class);
    }

    /**
     * @param WsdlPackage|null $wsdlPackage
     *
     * @return WsdlPackageContainerAwareFile
     */
    public function getWsdlPackageFile(WsdlPackage $wsdlPackage = null)
    {
        /** @var WsdlPackageContainerAwareFile $file */
        $file = $this->wsdlPackageFile;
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
        return $this->wsdlVersionFile;
    }

    /**
     * @return WsdlContainerAwareFile
     */
    public function getWsdlFile()
    {
        return $this->wsdlFile;
    }

    /**
     * @param WsdlPackage|null $wsdlPackage
     *
     * @return Inspector
     */
    public function getPackageInspector(WsdlPackage $wsdlPackage = null)
    {
        /** @var Inspector $packageInspector */
        $packageInspector = $this->inspector;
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
        return $this->dataToStructMapper;
    }

    /**
     * @return ServiceCaller
     */
    public function gePackageCaller()
    {
        return $this->serviceCaller;
    }

    /**
     * @param object|array $entity
     */
    protected function persistAndFlush($entity)
    {
        $em = $this->registry->getManager();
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
     * @param Event  $event
     *
     * @return
     */
    protected function dispatchEvent($name, Event $event)
    {
        return $this->eventDispatcher->dispatch($name, $event);
    }
}
