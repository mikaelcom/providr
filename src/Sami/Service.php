<?php

namespace App\Sami;

use Symfony\Component\Console\Output\OutputInterface;
use App\File\WsdlPackageContainerAwareFile;
use Symfony\Component\Process\Process;

class Service
{
    /**
     * Executable sami phar.
     *
     * @var string
     */
    protected $sami;

    /**
     * @param string $samiPath
     */
    public function __construct($samiPath)
    {
        $this->sami = $samiPath;
    }

    /**
     * @param WsdlPackageContainerAwareFile $packageFile
     * @param OutputInterface               $output
     *
     * @return int
     *
     * @throws \App\Exception\UndefinedPropertyException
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
