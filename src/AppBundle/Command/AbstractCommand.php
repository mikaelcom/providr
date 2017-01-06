<?php

namespace AppBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Command\LockableTrait;
use AppBundle\Repository\WsdlPackageRepository;
use AppBundle\Repository\WsdlVersionRepository;
use AppBundle\Repository\EntityRepository;
use AppBundle\Repository\WsdlRepository;
use AppBundle\Repository\EmailRepository;
use AppBundle\Email\Emailer;

abstract class AbstractCommand extends ContainerAwareCommand
{
    use LockableTrait;
    protected $input;
    protected $output;
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->input = $input;
        $this->output = $output;
        $key = sprintf('%s-%s-%s', $this->get('kernel')->getEnvironment(), str_replace('\\', '_', get_called_class()), $this->getName());
        if (!$this->lock($key)) {
            $this->writeln(sprintf('The command "%s" is already running in another process.', $this->getName()));
            die(0);
        }
    }
    /**
     * @param string $name
     * @param string $event
     */
    protected function dispatchEvent($name, $event)
    {
        return $this->get('event_dispatcher')->dispatch($name, $event);
    }
    /**
     * @param string $name
     * @return EntityRepository
     */
    protected function getRepository($name)
    {
        return $this->get('doctrine')->getRepository($name);
    }
    /**
     * @return WsdlRepository
     */
    protected function getWsdlRepository()
    {
        return $this->getRepository('AppBundle:Wsdl');
    }
    /**
     * @return WsdlPackageRepository
     */
    protected function getWsdlPackageRepository()
    {
        return $this->getRepository('AppBundle:WsdlPackage');
    }
    /**
     * @return WsdlVersionRepository
     */
    protected function getWsdlVersionRepository()
    {
        return $this->getRepository('AppBundle:WsdlVersion');
    }
    /**
     * @return EmailRepository
     */
    protected function getEmailRepository()
    {
        return $this->getRepository('AppBundle:Email');
    }
    /**
     * @return Emailer
     */
    protected function getEmailSender()
    {
        return $this->get('providr.emailer');
    }
    /**
     * @param string $id
     * @return object
     */
    protected function get($id)
    {
        return $this->getContainer()->get($id);
    }
    /**
     * @return void
     */
    protected function writeln()
    {
        call_user_func_array(array(
            $this->output,
            'writeln'
        ), func_get_args());
    }
}
