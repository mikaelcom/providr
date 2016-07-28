<?php
namespace AppBundle\File;

use AppBundle\Exception\UndefinedPropertyException;
use AppBundle\Entity\WsdlPackage;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;
use Composer\Package\Archiver\ZipArchiver;
use Symfony\Component\Filesystem\Exception\IOException;

class WsdlPackageFile extends AbstractFile
{
    /**
     * @var WsdlPackage
     */
    protected $package;
    /**
     * @var WsdlVersionFile
     */
    protected $wsdlVersionFile;
    /**
     * @return string
     */
    public function createZipFile()
    {
        return (new ZipArchiver())->archive($this->getPackageDir(), $this->getZipPath(), 'zip');
    }
    /**
     * @throws IOException
     */
    public function deletePackage()
    {
        if (is_dir($this->getPackageDir())) {
            $this->fs->remove($this->getPackageDir());
        }
        if ($this->isZipFileCreated()) {
            $this->fs->remove($this->getZipPath());
        }
    }
    /**
     * @param string $path
     * @return \Symfony\Component\Finder\Finder|\Symfony\Component\Finder\SplFileInfo[]
     */
    public function getFilePath($path)
    {
        return realpath(sprintf('%s/%s', $this->getPackageDir(), $path));
    }
    /**
     * @param string $path
     * @param string $highlight
     * @return NULL|string
     */
    public function getFileContent($path, $highlight = false)
    {
        $filePath = $this->getFilePath($path);
        if (empty($filePath)) {
            return null;
        }
        $content = file_get_contents($filePath);
        if ($highlight) {
            $content = str_replace(array(
                '<code>',
                '</code>'
            ), '', highlight_string($content, true));
        }
        return $content;
    }
    /**
     * @param string $from
     * @return Finder|SplFileInfo[]
     */
    public function getFiles($from = '')
    {
        return (new Finder())->in(sprintf('%s/%s', $this->getPackageDir(), $from))
            ->depth(0)
            ->sortByName();
    }
    /**
     * @throws UndefinedPropertyException
     * @return string
     */
    public function getPackageDir()
    {
        if (!$this->package instanceof WsdlPackage) {
            throw new UndefinedPropertyException('The package property must be properly set before any call');
        }
        if (!$this->wsdlVersionFile instanceof WsdlVersionFile) {
            throw new UndefinedPropertyException('The wsdlVersionFile property must be properly set before any call');
        }
        return sprintf('%s/%s/%d', $this->wsdlVersionFile->getWsdlDir(), $this->directory, $this->package->getId());
    }
    /**
     * @return int
     */
    public function getPackageFilesCount()
    {
        return $this->countFiles($this->getPackageDir(), 'src');
    }
    /**
     * @return int
     */
    public function getPackageFoldersCount()
    {
        return $this->countFolders($this->getPackageDir(), 'src');
    }
    /**
     * @return int
     */
    public function getPackageLinesCount()
    {
        return $this->countLines($this->getPackageDir(), 'src');
    }
    /**
     * @return int
     */
    public function getPackageSize()
    {
        return $this->getSize($this->getPackageDir(), 'src');
    }
    /**
     * Zip file path
     * @return string
     */
    public function getZipPath()
    {
        return sprintf('%s/../package-%s.zip', $this->getPackageDir(), $this->package->getId());
    }
    /**
     * @return boolean
     */
    public function isZipFileCreated()
    {
        return realpath($this->getZipPath()) !== false;
    }
    /**
     * @param WsdlPackage $package
     * @return WsdlPackageFile
     */
    public function setPackage(WsdlPackage $package)
    {
        $this->package = $package;
        return $this;
    }
    /**
     * @param WsdlVersionFile $file
     * @return WsdlPackageFile
     */
    public function setWsdlVersionFile(WsdlVersionFile $file)
    {
        $this->wsdlVersionFile = $file;
        return $this;
    }
}
