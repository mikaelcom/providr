<?php

namespace App\File;

use App\Entity\WsdlPackage;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

class WsdlPackageContainerAwareFile extends AbstractContainerAwareFile
{
    /**
     * @param WsdlPackage $package
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function deletePackage(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->deletePackage();
    }

    /**
     * @param WsdlPackage $package
     *
     * @return WsdlPackageFile
     */
    public function getPackageFile(WsdlPackage $package = null)
    {
        return $this->wsdlPackageFile
            ->setPackage($package ?? $this->entity)
            ->setWsdlVersionFile(
                $this->wsdlVersionFile
                ->setWsdl(($package ?? $this->entity)->getWsdlVersion())
                ->setWsdlFile(
                    $this->wsdlFile
                    ->setWsdl(($package ?? $this->entity)->getWsdlVersion()->getWsdl())
                )
            );
    }

    /**
     * @param WsdlPackage $package
     *
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getComposerFilePath(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getComposerPath();
    }

    /**
     * @param WsdlPackage $package
     *
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getDocDir(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getDocDir();
    }

    /**
     * @param string      $fileName
     * @param WsdlPackage $package
     *
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getDocFileContent($fileName, WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getDocFileContent($fileName);
    }

    /**
     * {@inheritdoc}
     *
     * @see App\File\AbstractFile::getDir()
     */
    public function getDir(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getPackageDir();
    }

    /**
     * @param string      $from
     * @param WsdlPackage $package
     *
     * @return Finder|SplFileInfo[]
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getFiles($from = '', WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getFiles($from);
    }

    /**
     * @param string      $path
     * @param WsdlPackage $package
     *
     * @return Finder|SplFileInfo[]
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getFilePath($path, WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getFilePath($path);
    }

    /**
     * @param string      $path
     * @param bool        $highlight
     * @param WsdlPackage $package
     *
     * @return string|null
     *
     * @throws \App\Exception\UndefinedPropertyException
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
     * @param WsdlPackage|null $package
     *
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getPackageDir(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getPackageDir();
    }

    /**
     * @param WsdlPackage $package
     *
     * @return int
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getPackageFilesCount(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->countFiles($this->getPackageDir(), 'src');
    }

    /**
     * @param WsdlPackage $package
     *
     * @return int
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getPackageLinesCount(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->countLines($this->getPackageDir(), 'src');
    }

    /**
     * @param WsdlPackage $package
     *
     * @return int
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getPackageFoldersCount(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getPackageFoldersCount($this->getPackageDir(), 'src');
    }

    /**
     * @param WsdlPackage $package
     *
     * @return int
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getPackageSize(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getSize($this->getPackageDir(), 'src');
    }

    /**
     * Takes care of creating the package ZIP archive on the fly if it does exist already.
     *
     * @param WsdlPackage $package
     *
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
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
     *
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getVersionDir(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->getVersionDir();
    }

    /**
     * Takes care of creating the package ZIP archive on the fly if it does exist already.
     *
     * @param WsdlPackage $package
     *
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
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
     *
     * @return bool
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function loadVendorAutoloadFile(WsdlPackage $package = null)
    {
        return $this->getPackageFile($package)->loadVendorAutoloadFile();
    }

    /**
     * @param WsdlPackage $package
     *
     * @return WsdlPackageContainerAwareFile
     */
    public function setPackage(WsdlPackage $package)
    {
        $this->entity = $package;

        return $this;
    }
}
