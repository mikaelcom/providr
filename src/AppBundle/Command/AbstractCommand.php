<?php
namespace AppBundle\Command;

use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use AppBundle\Repository\WsdlPackageRepository;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;

abstract class AbstractCommand extends ContainerAwareCommand
{
    protected $input;
    protected $output;
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->input = $input;
        $this->output = $output;
    }
    protected function writeln()
    {
        call_user_func_array(array(
            $this->output,
            'writeln'
        ), func_get_args());
    }
    protected function dispatchEvent($name, $event)
    {
        return $this->getContainer()
            ->get('event_dispatcher')
            ->dispatch($name, $event);
    }
    /**
     * @return WsdlPackageRepository
     */
    protected function getWsdlPackageRepository()
    {
        return $this->getContainer()
            ->get('doctrine')
            ->getRepository('AppBundle:WsdlPackage');
    }
    /**
     * @param string $id
     * @return object
     */
    public function get($id)
    {
        return $this->getContainer()->get($id);
    }
}

