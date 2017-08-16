<?php

namespace AppBundle\File;

use AppBundle\Entity\WsdlPackage;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

class WsdlPackageContainerAwareFile extends AbstractContainerAwareFile
{
    /**
     * @var WsdlPackageFile
     */
    protected $packageFile;
    /**
     * @param WsdlPackage $package
     */
    public function deletePackage(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->deletePackage();
    }
    /**
     * @param WsdlPackage $package
     * @return WsdlPackageFile
     */
    public function getPackageFile(WsdlPackage $package = null)
    {
        if (!isset($this->packageFile) || $package instanceof WsdlPackage) {
            $package = empty($package) ? $this->entity : $package;
            $this->packageFile = $this->getWsdlPackageFile()->setPackage($package)->setWsdlVersionFile($this->getWsdlVersionFile()->setWsdl($package->getWsdlVersion())->setWsdlFile($this->getWsdlFile()->setWsdl($package->getWsdlVersion()
                ->getWsdl())));
        }
        return $this->packageFile;
    }
    /**
     * @param WsdlPackage $package
     * @return string
     */
    public function getComposerFilePath(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getComposerPath();
    }
    /**
     * @param WsdlPackage $package
     * @return string
     */
    public function getDocDir(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getDocDir();
    }
    /**
     * @param string $fileName
     * @param WsdlPackage $package
     * @return string
     */
    public function getDocFileContent($fileName, WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getDocFileContent($fileName);
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\File\AbstractFile::getDir()
     */
    public function getDir(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getPackageDir();
    }
    /**
     * @param string $from
     * @param WsdlPackage $package
     * @return Finder|SplFileInfo[]
     */
    public function getFiles($from = '', WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getFiles($from);
    }
    /**
     * @param string $path
     * @param WsdlPackage $package
     * @return \Symfony\Component\Finder\Finder|\Symfony\Component\Finder\SplFileInfo[]
     */
    public function getFilePath($path, WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getFilePath($path);
    }
    /**
     * @param string $path
     * @param string $highlight
     * @param WsdlPackage $package
     * @return NULL|string
     */
    public function getFileContent($path, $highlight = false, WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getFileContent($path, $highlight);
    }
    /**
     * @return WsdlPackage
     */
    public function getPackage()
    {
        return $this->entity;
    }
    /**
     * @return string
     */
    public function getPackageDir(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getPackageDir();
    }
    /**
     * @param WsdlPackage $package
     * @return int
     */
    public function getPackageFilesCount(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->countFiles($this->getPackageDir(), 'src');
    }
    /**
     * @param WsdlPackage $package
     * @return int
     */
    public function getPackageLinesCount(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->countLines($this->getPackageDir(), 'src');
    }
    /**
     * @param WsdlPackage $package
     * @return int
     */
    public function getPackageFoldersCount(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getPackageFoldersCount($this->getPackageDir(), 'src');
    }
    /**
     * @param WsdlPackage $package
     * @return int
     */
    public function getPackageSize(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getSize($this->getPackageDir(), 'src');
    }
    /**
     * Takes care of creating the package ZIP archive on the fly if it does exist already
     * @param WsdlPackage $package
     * @return string
     */
    public function getSamiPath(WsdlPackage $package = null)
    {
        $packageFile = $this->getPackageFile($package);
        if (!$packageFile->isSamiFileCreated()) {
            $packageFile->createSamiFile();
        }
        return $packageFile->getSamiPath();
    }
    /**
     * @param WsdlPackage $package
     * @return string
     */
    public function getVersionDir(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getVersionDir();
    }
    /**
     * Takes care of creating the package ZIP archive on the fly if it does exist already
     * @param WsdlPackage $package
     * @return string
     */
    public function getZipPath(WsdlPackage $package = null)
    {
        $packageFile = $this->getPackageFile($package);
        if (!$packageFile->isZipFileCreated()) {
            return $packageFile->createZipFile();
        }
        return $packageFile->getZipPath();
    }
    /**
     * @param WsdlPackage $package
     * @return boolean
     */
    public function loadVendorAutoloadFile(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->loadVendorAutoloadFile();
    }
    /**
     * @param WsdlVersion $version
     * @return WsdlPackageContainerAwareFile
     */
    public function setPackage(WsdlPackage $package)
    {
        $this->entity = $package;
        return $this;
    }
}
