<?php
namespace AppBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use AppBundle\Repository\WsdlPackageRepository;
use AppBundle\Repository\WsdlVersionRepository;
use AppBundle\Repository\EntityRepository;
use AppBundle\Repository\WsdlRepository;

abstract class AbstractCommand extends ContainerAwareCommand
{
    protected $input;
    protected $output;
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->input = $input;
        $this->output = $output;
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
