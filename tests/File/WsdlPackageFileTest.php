<?php

namespace Tests\File;

use Tests\TestCase;
use AppBundle\File\WsdlPackageFile;
use Tests\Entity\WsdlPackage;
use Tests\Entity\WsdlVersion;
use Tests\Entity\Wsdl;

class WsdlPackageFileTest extends TestCase
{
    /**
     * {@inheritDoc}
     * @see \Tests\TestCase::getSection()
     */
    protected function getSection()
    {
        return 'file';
    }
    /**
     * @return WsdlPackage
     */
    protected function getPackage()
    {
        $wsdl = (new Wsdl())->setId(1);
        $version = (new WsdlVersion())->setId(1)->setWsdl($wsdl);
        return (new WsdlPackage())->setId(1)->setWsdlVersion($version);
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
    /**
     *
     */
    public function testGetFilePath()
    {
        $this->assertIsReadable($this->getPackageFile($this->getPackage())->getFilePath('.gitkeep'));
    }
    /**
     *
     */
    public function testGetComposerPath()
    {
        $this->assertIsReadable($this->getPackageFile($this->getPackage())->getComposerPath());
    }
    /**
     *
     */
    public function testGetTypeHierarchyPath()
    {
        $this->assertIsReadable($this->getPackageFile($this->getPackage())->getTypeHierarchyPath());
    }
    /**
     *
     */
    public function testIsTypeHierarchyFileCreatedPath()
    {
        $this->assertTrue($this->getPackageFile($this->getPackage())->isTypeHierarchyFileCreated());
    }
    /**
     *
     */
    public function testGetComposerPathErrorException()
    {
        $package = $this->getPackage()->setId(2);
        $this->assertFalse(is_readable($this->getPackageFile($package)->getComposerPath()));
    }
    /**
     * @expectedException \PHPUnit_Framework_Exception
     */
    public function testGetTypeHierarchyPathException()
    {
        $package = $this->getPackage()->setId(2);
        $this->assertIsReadable($this->getPackageFile($package)->getTypeHierarchyPath());
    }
    /**
     *
     */
    public function testIsTypeHierarchyFileCreatedPathError()
    {
        $package = $this->getPackage()->setId(2);
        $this->assertFalse($this->getPackageFile($package)->isTypeHierarchyFileCreated());
    }
}
