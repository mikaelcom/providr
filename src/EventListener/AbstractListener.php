<?php

namespace App\EventListener;

use App\Entity\Invoice;
use App\Entity\User;
use App\Entity\Wsdl;
use App\Entity\WsdlPackage;
use App\Entity\WsdlVersion;
use Doctrine\Bundle\DoctrineBundle\Registry;
use App\File\AbstractContainerAwareFile;
use App\Repository\WsdlPackageRepository;
use App\Repository\WsdlVersionRepository;
use App\Repository\WsdlRepository;
use App\Repository\UserRepository;
use App\Email\Emailer;
use App\Email\UserEmailer;
use App\Ping\Pingomatic;
use App\Repository\InvoiceRepository;
use Monolog\Logger;
use Doctrine\Common\Persistence\ManagerRegistry;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

abstract class AbstractListener
{
    /**
     * @var AbstractContainerAwareFile
     */
    private $file;

    /**
     * @var ManagerRegistry
     */
    private $registry;

    /**
     * @var EventDispatcherInterface
     */
    private $eventDispatcher;

    /**
     * @var Emailer
     */
    private $emailer;

    /**
     * @var UserEmailer
     */
    private $userEmailer;

    /**
     * @var Pingomatic
     */
    private $pingomatic;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @var string
     */
    private $env;

    public function __construct(
        ?ManagerRegistry $registry = null,
        ?EventDispatcherInterface $eventDispatcher = null,
        ?Emailer $emailer = null,
        ?UserEmailer $userEmailer = null,
        ?Pingomatic $pingomatic = null,
        ?LoggerInterface $logger = null,
        ?string $env = null
    ) {
        $this->registry = $registry;
        $this->eventDispatcher = $eventDispatcher;
        $this->emailer = $emailer;
        $this->userEmailer = $userEmailer;
        $this->pingomatic = $pingomatic;
        $this->logger = $logger;
        $this->env = $env;
    }

    protected function getInvoiceRepository(): InvoiceRepository
    {
        return $this->getRepository(Invoice::class);
    }

    protected function getFile(): AbstractContainerAwareFile
    {
        return $this->file;
    }

    protected function getPackageRepository(): WsdlPackageRepository
    {
        return $this->getRepository(WsdlPackage::class);
    }

    protected function getVersionRepository(): WsdlVersionRepository
    {
        return $this->getRepository(WsdlVersion::class);
    }

    protected function getUserRepository(): UserRepository
    {
        return $this->getRepository(User::class);
    }

    protected function getWsdlRepository(): WsdlRepository
    {
        return $this->getRepository(Wsdl::class);
    }

    protected function getRepository($name)
    {
        return $this->registry->getRepository($name);
    }

    /**
     * @param object|array $entity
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
        return $this->emailer;
    }

    /**
     * @return UserEmailer
     */
    protected function getUserEmailer()
    {
        return $this->userEmailer;
    }

    /**
     * @return Pingomatic
     */
    protected function getPingomatic()
    {
        return $this->pingomatic;
    }

    /**
     * @return bool
     */
    protected function isDev()
    {
        return 'dev' === $this->env;
    }

    /**
     * @return bool
     */
    protected function isProd()
    {
        return 'prod' === $this->env;
    }

    /**
     * @return Registry
     */
    protected function getDoctrine()
    {
        return $this->registry;
    }

    /**
     * @return Logger
     */
    protected function getLogger()
    {
        return $this->logger;
    }

    protected function dispatchEvent($name, $event)
    {
        return $this->eventDispatcher->dispatch($name, $event);
    }

    public function setFile(AbstractContainerAwareFile $file)
    {
        $this->file = $file;

        return $this;
    }
}
