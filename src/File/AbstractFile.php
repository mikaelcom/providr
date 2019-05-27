<?php

namespace App\File;

use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Exception\IOException;

abstract class AbstractFile
{
    const EXTENSION_PHP = 'php';
    const COUNT_FILES_CMD = 'cd %1$s && find %2$s -type f -name \'*.%3$s\' | wc -l;';
    const COUNT_FOLDERS_CMD = 'cd %1$s && find %2$s -type d | wc -l;';
    const COUNT_LINES_CMD = 'cd %1$s && find %2$s -type f -name \'*.%3$s\' | xargs cat | wc -l;';
    const GET_SIZE_CMD = 'cd %1$s && du -hs %2$s;';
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

    /**
     * @param string $webDirectory
     * @param string $targetDirectory
     */
    public function __construct($webDirectory, $targetDirectory)
    {
        if (empty($this->webDirectory = realpath($webDirectory))) {
            throw new IOException(sprintf('Unable to find web directory (%s)', $webDirectory));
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
     * @param array  $arguments
     *
     * @return string
     */
    protected function getFullPath($pattern, $arguments)
    {
        return sprintf('%s/%s', $this->webDirectory, vsprintf($pattern, is_array($arguments) ? $arguments : [
            $arguments,
        ]));
    }

    /**
     * @param string $fullPath
     *
     * @return bool
     */
    protected function exists($fullPath)
    {
        return $this->fs->exists($fullPath);
    }

    /**
     * @param string $topDir
     * @param string $intoDir
     * @param string $extension
     *
     * @return int
     */
    protected function countFiles($topDir, $intoDir, $extension = self::EXTENSION_PHP)
    {
        return $this->executeCmd(sprintf(self::COUNT_FILES_CMD, $topDir, $intoDir, $extension));
    }

    /**
     * @param string $topDir
     * @param string $intoDir
     *
     * @return int
     */
    protected function countFolders($topDir, $intoDir)
    {
        return $this->executeCmd(sprintf(self::COUNT_FOLDERS_CMD, $topDir, $intoDir));
    }

    /**
     * @param string $topDir
     * @param string $intoDir
     * @param string $extension
     *
     * @return int
     */
    protected function countLines($topDir, $intoDir, $extension = self::EXTENSION_PHP)
    {
        return $this->executeCmd(sprintf(self::COUNT_LINES_CMD, $topDir, $intoDir, $extension));
    }

    /**
     * @param string $topDir
     * @param string $intoDir
     *
     * @return int
     */
    protected function getSize($topDir, $intoDir)
    {
        return implode('', array_slice(explode("\t", $this->executeCmd(sprintf(self::GET_SIZE_CMD, $topDir, $intoDir))), 0, 1));
    }

    /**
     * @param string $cmd
     *
     * @return mixed
     */
    protected function executeCmd($cmd)
    {
        return exec($cmd);
    }

    /**
     * Return applicable mime type for code mirror.
     *
     * @param string $filename
     *
     * @return string
     */
    public static function getMimeType($filename)
    {
        switch (implode('', array_slice(explode('.', basename($filename)), -1, 1))) {
            case 'dist':
                return self::getMimeType(implode('.', array_slice(explode('.', $filename), 0, -1)));
                break;
            case 'json':
            case 'lock':
                return 'application/json';
                break;
            case 'md':
                return 'text/x-markdown';
                break;
            case 'php':
                return 'application/x-httpd-php';
                break;
            case 'xml':
            case 'wsdl':
                return 'application/xml';
                break;
            default:
                return 'text/plain';
                break;
        }
    }

    /**
     * @param $filepath
     *
     * @return SplFileInfo
     */
    public function getFile($filepath)
    {
        return new SplFileInfo($filepath, $filepath, $filepath);
    }

    /**
     * @param string $from
     *
     * @return string
     */
    public function getParentDir($from = '')
    {
        $dirs = array_slice(explode('/', $from), 0, -1);

        return empty($dirs) ? '' : implode('/', $dirs);
    }
}
