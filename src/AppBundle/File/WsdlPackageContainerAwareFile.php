<?php
namespace AppBundle\File;

use AppBundle\Entity\WsdlPackage;
use Symfony\Component\Finder\Finder;

class WsdlPackageContainerAwareFile extends AbstractContainerAwareFile
{
    /**
     * @var WsdlPackageFile
     */
    protected $packageFile;
    /**
     * @param WsdlVersion $version
     * @return WsdlPackageContainerAwareFile
     */
    public function setPackage(WsdlPackage $package)
    {
        $this->entity = $package;
        return $this;
    }
    /**
     * @param WsdlPackage $package
     * @return WsdlPackageFile
     */
    public function getPackageFile(WsdlPackage $package = null)
    {
        if (!isset($this->packageFile) || $package instanceof WsdlPackage) {
            $package = empty($package) ? $this->entity : $package;
            $this->packageFile = $this->getWsdlPackageFile()
                ->setPackage($package)
                ->setWsdlVersionFile($this->getWsdlVersionFile()
                ->setWsdl($package->getWsdlVersion())
                ->setWsdlFile($this->getWsdlFile()
                ->setWsdl($package->getWsdlVersion()
                ->getWsdl())));
        }
        return $this->packageFile;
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
     * @return \Symfony\Component\Finder\Finder|\Symfony\Component\Finder\SplFileInfo[]
     */
    public function getFiles($from = '', WsdlPackage $package = null)
    {
        return (new Finder())->in(sprintf('%s/%s', $this->getDir($package), $from))
            ->depth(0)
            ->sortByName();
    }
    /**
     * @param string $path
     * @param WsdlPackage $package
     * @return \Symfony\Component\Finder\Finder|\Symfony\Component\Finder\SplFileInfo[]
     */
    public function getFilePath($path, WsdlPackage $package = null)
    {
        return realpath(sprintf('%s/%s', $this->getDir($package), $path));
    }
    /**
     * @param string $path
     * @param string $highlight
     * @param WsdlPackage $package
     * @return NULL|string
     */
    public function getFileContent($path, $highlight = false, WsdlPackage $package = null)
    {
        $filePath = $this->getFilePath($path, $package);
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
     * @param WsdlPackage $package
     * @return \Symfony\Component\Finder\Finder|\Symfony\Component\Finder\SplFileInfo[]
     */
    public function getParentDir($from = '', WsdlPackage $package = null)
    {
        $dirs = array_slice(explode('/', $from), 0, -1);
        return empty($dirs) ? '' : implode('/', $dirs);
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
}
