<?php

namespace AppBundle\File;

use AppBundle\Exception\UndefinedPropertyException;
use AppBundle\Entity\WsdlPackage;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;
use Composer\Package\Archiver\ZipArchiver;
use Symfony\Component\Filesystem\Exception\IOException;
use WsdlToPhp\PhpGenerator\Component\PhpFile;
use AppBundle\Sami\ConfigFile;

class WsdlPackageFile extends AbstractFile
{
    const DOC_DIR = 'doc';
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
        return (new ZipArchiver())->archive($this->getPackageDir(), $this->getZipPath(), 'zip', [
            self::DOC_DIR,
        ]);
    }
    /**
     * @return string
     */
    public function createSamiFile()
    {
        $phpFile = new ConfigFile($this);
        return $this->fs->dumpFile($this->getSamiPath(), $phpFile->toString());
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
    public function fixWsdlPaths()
    {
        $this->fixComposerFile()->fixTutorialFile();
    }
    /**
     * Ensure local path is not contained by composer file
     * @return \AppBundle\File\WsdlPackageFile
     */
    protected function fixComposerFile()
    {
        if ($this->isComposerFileCreated()) {
            $content = file_get_contents($this->getComposerPath());
            if (!empty($content)) {
                $content = str_replace(sprintf('%s/', $this->getVersionDir()), '', $content);
                file_put_contents($this->getComposerPath(), $content);
            }
        }
        return $this;
    }
    /**
     * Ensure local path is not contained by tutorial file
     * @return \AppBundle\File\WsdlPackageFile
     */
    protected function fixTutorialFile()
    {
        if ($this->isTutorialFileCreated()) {
            $content = file_get_contents($this->getTutorialPath());
            if (!empty($content)) {
                $content = str_replace(sprintf('%s/', $this->getVersionDir()), '', $content);
                file_put_contents($this->getTutorialPath(), $content);
            }
        }
        return $this;
    }
    /**
     * composer.json file path
     * @return string
     */
    public function getComposerPath()
    {
        return sprintf('%s/composer.json', $this->getPackageDir());
    }
    /**
     * doc directory path
     * @return string
     */
    public function getDocDir()
    {
        $docDir = sprintf('%s/%s', $this->getPackageDir(), self::DOC_DIR);
        if (!$this->fs->exists($docDir)) {
            $this->fs->mkdir($docDir);
        }
        return $docDir;
    }
    /**
     * doc directory path
     * @param string $fileName
     * @return string
     */
    public function getDocFileContent($fileName)
    {
        $docContent = '';
        $docDir = $this->getDocDir();
        $filePath = realpath(sprintf('%s/%s', $docDir, $fileName));
        if (file_exists($filePath)) {
            $matches = [];
            preg_match("#<\s*?body\b[^>]*>(.*?)</body\b[^>]*>#s", file_get_contents($filePath), $matches);
            $docContent = $matches[1];
        }
        return $docContent;
    }
    /**
     * vendor/autoload.php file path
     * @return string
     */
    public function getVendorAutoloadPath()
    {
        return sprintf('%s/vendor/autoload.php', $this->getPackageDir());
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
            $content = str_replace([
                '<code>',
                '</code>',
            ], '', highlight_string($content, true));
        }
        return $content;
    }
    /**
     * @param string $from
     * @return Finder|SplFileInfo[]
     */
    public function getFiles($from = '')
    {
        $dir = sprintf('%s/%s', $this->getPackageDir(), $from);
        return is_dir($dir) ? (new Finder())->in($dir)->exclude(self::DOC_DIR)->depth(0)->sortByName() : [];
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
        return sprintf('%s/%s/%d', $this->getVersionDir(), $this->directory, $this->package->getId());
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
     * Sami file path
     * @return string
     */
    public function getSamiPath()
    {
        return sprintf('%s/../sami-%s.php', $this->getPackageDir(), $this->package->getId());
    }
    /**
     * tutorial.php file path
     * @return string
     */
    public function getTutorialPath()
    {
        return sprintf('%s/tutorial.php', $this->getPackageDir());
    }
    /**
     * @throws UndefinedPropertyException
     * @return string
     */
    public function getVersionDir()
    {
        if (!$this->wsdlVersionFile instanceof WsdlVersionFile) {
            throw new UndefinedPropertyException('The wsdlVersionFile property must be properly set before any call');
        }
        return $this->wsdlVersionFile->getWsdlDir();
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
    public function isComposerFileCreated()
    {
        return realpath($this->getComposerPath()) !== false;
    }
    /**
     * @return boolean
     */
    public function isSamiFileCreated()
    {
        return realpath($this->getSamiPath()) !== false;
    }
    /**
     * @return boolean
     */
    public function isTutorialFileCreated()
    {
        return realpath($this->getTutorialPath()) !== false;
    }
    /**
     * @return boolean
     */
    public function isVendorAutoloadFileCreated()
    {
        return realpath($this->getVendorAutoloadPath()) !== false;
    }
    /**
     * @return boolean
     */
    public function isZipFileCreated()
    {
        return realpath($this->getZipPath()) !== false;
    }
    /**
     * @return boolean
     */
    public function loadVendorAutoloadFile()
    {
        if ($this->isVendorAutoloadFileCreated()) {
            require_once $this->getVendorAutoloadPath();
            return true;
        }
        return false;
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
     * @return WsdlPackage
     */
    public function getPackage()
    {
        return $this->package;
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
