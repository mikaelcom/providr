<?php
namespace AppBundle\File;

use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Exception\IOException;

abstract class AbstractFile
{
    /**
     * @var string
     */
    protected $webDirectory;
    /**
     * @var string
     */
    protected $directory;
    /**
     * @var Filesystem
     */
    protected $fs;
    public function __construct($webDirectory, $targetDirectory)
    {
        if (empty($this->webDirectory = realpath($webDirectory))) {
            throw new IOException('Unable to find web directory');
        }
        $this->directory = $targetDirectory;
        $this->fs = new Filesystem();
    }
    /**
     * @return string
     */
    public function getDir()
    {
        return $this->directory;
    }
    /**
     * @param strign $pattern
     * @param array $arguments
     * @return string
     */
    protected function getFullPath($pattern, $arguments)
    {
        return sprintf('%s/%s', $this->webDirectory, vsprintf($pattern, is_array($arguments) ? $arguments : array(
            $arguments
        )));
    }
    /**
     * @param string $fullPath
     * @return boolean
     */
    protected function exists($fullPath)
    {
        return $this->fs->exists($fullPath);
    }
}
