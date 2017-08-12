<?php

namespace AppBundle\Sami;

use Sami\Sami;
use Symfony\Component\Console\Output\OutputInterface;
use AppBundle\File\WsdlPackageContainerAwareFile;
use Symfony\Component\Process\Process;

class Service
{
    /**
     * Executable sami phar
     * @var Sami
     */
    protected $sami;
    /**
     * @param string $sami
     */
    public function __construct($sami)
    {
        $this->sami = $sami;
    }
    /**
     * @param string $basePath
     */
    public function generate(WsdlPackageContainerAwareFile $packageFile, OutputInterface $output)
    {
        $process = new Process(sprintf('%s update %s', $this->sami, $packageFile->getSamiPath($packageFile->getPackage())));
        $process->setTimeout(3600);
        $output->writeln($process->getCommandLine());
        return $process->run(function () use ($output) {
            foreach (func_get_args() as $arg) {
                $output->writeln($arg);
            }
        });
    }
}
