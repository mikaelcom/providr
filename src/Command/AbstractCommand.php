<?php

namespace App\Command;

use App\Entity\Email;
use App\Entity\User;
use App\Entity\Wsdl;
use App\Entity\WsdlPackage;
use App\Entity\WsdlVersion;
use App\Repository\EmailRepository;
use App\Repository\EntityRepository;
use App\Repository\UserRepository;
use App\Repository\WsdlPackageRepository;
use App\Repository\WsdlRepository;
use App\Repository\WsdlVersionRepository;
use Doctrine\Common\Persistence\ManagerRegistry;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Command\LockableTrait;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

abstract class AbstractCommand extends Command
{
    use LockableTrait;

    protected $env;

    protected $input;
    protected $output;

    protected $registry;
    protected $eventDispatcher;

    public function __construct(
        EventDispatcherInterface $eventDispatcher,
        ManagerRegistry $registry,
        string $env,
        $name = null
    ) {
        parent::__construct($name);
        $this->env = $env;
        $this->registry = $registry;
        $this->eventDispatcher = $eventDispatcher;
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->input = $input;
        $this->output = $output;
        $key = sprintf('%s-%s-%s', $this->env, str_replace('\\', '_', get_called_class()), $this->getName());
        if (!$this->lock($key)) {
            $this->writeln(sprintf('The command "%s" is already running in another process.', $this->getName()));
            die(0);
        }
    }

    /**
     * @param string $name
     * @param string $event
     *
     * @return
     */
    protected function dispatchEvent($name, $event)
    {
        return $this->eventDispatcher->dispatch($name, $event);
    }

    /**
     * @param string $name
     *
     * @return EntityRepository
     */
    protected function getRepository($name)
    {
        return $this->registry->getRepository($name);
    }

    /**
     * @return WsdlRepository
     */
    protected function getWsdlRepository()
    {
        return $this->getRepository(Wsdl::class);
    }

    /**
     * @return WsdlPackageRepository
     */
    protected function getWsdlPackageRepository()
    {
        return $this->getRepository(WsdlPackage::class);
    }

    /**
     * @return WsdlVersionRepository
     */
    protected function getWsdlVersionRepository()
    {
        return $this->getRepository(WsdlVersion::class);
    }

    /**
     * @return EmailRepository
     */
    protected function getEmailRepository()
    {
        return $this->getRepository(Email::class);
    }

    /**
     * @return UserRepository
     */
    protected function getUserRepository()
    {
        return $this->getRepository(User::class);
    }

    protected function writeln()
    {
        call_user_func_array([
            $this->output,
            'writeln',
        ], func_get_args());
    }
}
