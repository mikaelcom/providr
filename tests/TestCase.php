<?php

namespace Tests;

use Symfony\Component\DependencyInjection\Dump\Container;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use AppBundle\File\WsdlPackageFile;
use Tests\Entity\WsdlPackage;
use Tests\Entity\WsdlVersion;
use Tests\Entity\Wsdl;
use AppBundle\Generator\Options;

abstract class TestCase extends WebTestCase
{
    /**
     * @var Container
     */
    protected $container;

    public function setUp()
    {
        self::bootKernel([
            'environment' => 'test',
            'debug' => true,
        ]);
        $this->container = static::$kernel->getContainer();
    }

    /**
     * Should return the section.
     *
     * @return string
     */
    abstract protected function getSection();

    /**
     * @param string $subFolder
     *
     * @return string
     */
    protected function getPath($subFolder)
    {
        return sprintf(__DIR__.'/resources/%s/%s', $subFolder, $this->getSection());
    }

    /**
     * @param string $name
     *
     * @return string
     */
    protected function getResourceContent($name, $subFolder)
    {
        return file_get_contents(sprintf('%s/%s', $this->getPath($subFolder), $name));
    }

    /**
     * @return WsdlPackage
     */
    protected function getPackage()
    {
        $wsdl = (new Wsdl())->setId(1);
        $version = (new WsdlVersion())->setId(1)->setWsdl($wsdl);

        return (new WsdlPackage())->setId(1)->setWsdlVersion($version)->setOptions([
            Options::STRUCTS_FOLDER => 'StructType',
            Options::SERVICES_FOLDER => 'ServiceType',
            Options::ARRAYS_FOLDER => 'ArrayType',
            Options::ENUMS_FOLDER => 'EnumType',
        ]);
    }

    /**
     * @return WsdlPackageFile
     */
    protected function getPackageFile(WsdlPackage $package)
    {
        /** @var \AppBundle\File\WsdlFile $wsdlFile */
        $wsdlFile = $this->container->get('providr.basic_wsdl_file_test');
        $wsdlFile->setWsdl($package->getWsdlVersion()->getWsdl());
        /** @var \AppBundle\File\WsdlVersionFile $versionFile */
        $versionFile = $this->container->get('providr.basic_wsdl_version_file_test');
        $versionFile->setWsdl($package->getWsdlVersion())->setWsdlFile($wsdlFile);
        /** @var \AppBundle\File\WsdlPackageFile $packageFile */
        $packageFile = $this->container->get('providr.basic_wsdl_package_file_test');

        return $packageFile->setPackage($package)->setWsdlVersionFile($versionFile);
    }
}
