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
    public function testGetComposerPathErrorException()
    {
        $package = $this->getPackage()->setId(2);
        $this->assertFalse(is_readable($this->getPackageFile($package)->getComposerPath()));
    }
}
