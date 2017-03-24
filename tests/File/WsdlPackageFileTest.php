<?php

namespace Tests\File;

use Tests\TestCase;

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
