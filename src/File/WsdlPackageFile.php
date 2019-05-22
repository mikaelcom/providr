<?php

namespace App\File;

use App\Exception\UndefinedPropertyException;
use App\Entity\WsdlPackage;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;
use Composer\Package\Archiver\ZipArchiver;
use App\Sami\ConfigFile;
use InvalidArgumentException;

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
     * @var string
     */
    protected $samiThemePath;

    public function __construct(string $webDirectory, string $wsdlPackagesDirectory, string $samiThemePath)
    {
        parent::__construct($webDirectory, $wsdlPackagesDirectory);
        $this->samiThemePath = $samiThemePath;
    }

    /**
     * @return string
     *
     * @throws UndefinedPropertyException
     */
    public function createZipFile()
    {
        return (new ZipArchiver())->archive($this->getPackageDir(), $this->getZipPath(), 'zip', [
            self::DOC_DIR,
        ]);
    }

    /**
     * @return string
     *
     * @throws UndefinedPropertyException
     */
    public function createSamiFile()
    {
        $phpFile = new ConfigFile($this, $this->samiThemePath);

        return $this->fs->dumpFile($this->getSamiPath(), $phpFile->toString());
    }

    /**
     * @throws UndefinedPropertyException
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
     * Ensure local path is not contained by composer file.
     *
     * @return WsdlPackageFile
     *
     * @throws UndefinedPropertyException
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
     * Ensure local path is not contained by tutorial file.
     *
     * @return WsdlPackageFile
     *
     * @throws UndefinedPropertyException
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
     * composer.json file path.
     *
     * @return string
     *
     * @throws UndefinedPropertyException
     */
    public function getComposerPath()
    {
        return sprintf('%s/composer.json', $this->getPackageDir());
    }

    /**
     * doc directory path.
     *
     * @return string
     *
     * @throws UndefinedPropertyException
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
     * doc directory path.
     *
     * @param string $fileName
     *
     * @return string
     *
     * @throws UndefinedPropertyException
     */
    public function getDocFileContent($fileName)
    {
        $docContent = '';
        $docDir = $this->getDocDir();
        $filePath = realpath(sprintf('%s/%s', $docDir, $fileName));
        if (file_exists($filePath)) {
            $docContent = file_get_contents($filePath);
        }

        return $docContent;
    }

    /**
     * vendor/autoload.php file path.
     *
     * @return string
     *
     * @throws UndefinedPropertyException
     */
    public function getVendorAutoloadPath()
    {
        return sprintf('%s/vendor/autoload.php', $this->getPackageDir());
    }

    /**
     * @param string $path
     *
     * @return Finder|SplFileInfo[]
     *
     * @throws UndefinedPropertyException
     */
    public function getFilePath($path)
    {
        return realpath(sprintf('%s/%s', $this->getPackageDir(), $path));
    }

    /**
     * @param string $path
     * @param bool   $highlight
     *
     * @return string|null
     *
     * @throws UndefinedPropertyException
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
     *
     * @return Finder|SplFileInfo[]
     *
     * @throws UndefinedPropertyException
     */
    public function getFiles($from = '')
    {
        $dir = sprintf('%s/%s', $this->getPackageDir(), $from);

        if (is_dir($dir)) {
            return (new Finder())->in($dir)->exclude(self::DOC_DIR)->depth(0)->sortByName();
        } else {
            return [];
        }
    }

    /**
     * @throws UndefinedPropertyException
     *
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
     *
     * @throws UndefinedPropertyException
     */
    public function getPackageFilesCount()
    {
        return $this->countFiles($this->getPackageDir(), 'src');
    }

    /**
     * @return int
     *
     * @throws UndefinedPropertyException
     */
    public function getPackageFoldersCount()
    {
        return $this->countFolders($this->getPackageDir(), 'src');
    }

    /**
     * @return int
     *
     * @throws UndefinedPropertyException
     */
    public function getPackageLinesCount()
    {
        return $this->countLines($this->getPackageDir(), 'src');
    }

    /**
     * @return int
     *
     * @throws UndefinedPropertyException
     */
    public function getPackageSize()
    {
        return $this->getSize($this->getPackageDir(), 'src');
    }

    /**
     * Sami file path.
     *
     * @return string
     *
     * @throws UndefinedPropertyException
     */
    public function getSamiPath()
    {
        return sprintf('%s/../sami-%s.php', $this->getPackageDir(), $this->package->getId());
    }

    /**
     * tutorial.php file path.
     *
     * @return string
     *
     * @throws UndefinedPropertyException
     */
    public function getTutorialPath()
    {
        return sprintf('%s/tutorial.php', $this->getPackageDir());
    }

    /**
     * @throws UndefinedPropertyException
     *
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
     * Zip file path.
     *
     * @return string
     *
     * @throws UndefinedPropertyException
     */
    public function getZipPath()
    {
        return sprintf('%s/../package-%s.zip', $this->getPackageDir(), $this->package->getId());
    }

    /**
     * @return bool
     *
     * @throws UndefinedPropertyException
     */
    public function isComposerFileCreated()
    {
        return false !== realpath($this->getComposerPath());
    }

    /**
     * @return bool
     *
     * @throws UndefinedPropertyException
     */
    public function isSamiFileCreated()
    {
        return false !== realpath($this->getSamiPath());
    }

    /**
     * @return bool
     *
     * @throws UndefinedPropertyException
     */
    public function isTutorialFileCreated()
    {
        return false !== realpath($this->getTutorialPath());
    }

    /**
     * @return bool
     *
     * @throws UndefinedPropertyException
     */
    public function isVendorAutoloadFileCreated()
    {
        return false !== realpath($this->getVendorAutoloadPath());
    }

    /**
     * @return bool
     *
     * @throws UndefinedPropertyException
     */
    public function isZipFileCreated()
    {
        return false !== realpath($this->getZipPath());
    }

    /**
     * @return bool
     *
     * @throws UndefinedPropertyException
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
     *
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
     *
     * @return WsdlPackageFile
     */
    public function setWsdlVersionFile(WsdlVersionFile $file)
    {
        $this->wsdlVersionFile = $file;

        return $this;
    }

    public function getWsdlVersionFile(): ?WsdlVersionFile
    {
        return $this->wsdlVersionFile;
    }
}
