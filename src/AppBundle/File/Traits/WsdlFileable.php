<?php
namespace AppBundle\File\Traits;

use AppBundle\Entity\ProjectCreation;
use WsdlToPhp\PackageGenerator\Generator\Utils;
use AppBundle\Exception\UnableToExtractWsdlArchiveException;
use AppBundle\Exception\EmptyWsdlContentException;
use AppBundle\Exception\EmptyWsdlFromUriException;
use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;

trait WsdlFileable {
    protected $wsdl;
    /**
     * @return boolean
     */
    public function wsdlExists()
    {
        return $this->exists($this->getWsdlPath());
    }
    /**
     * @throws UndefinedPropertyException
     * @return string
     */
    public function getWsdlPath()
    {
        return sprintf('%s/main.wsdl', $this->getWsdlDir());
    }
    /**
     * @throws UnableToExtractWsdlArchiveException
     * @throws EmptyWsdlContentException
     * @throws EmptyWsdlFromUriException
     * @throws IOException If the file cannot be written to.
     * @return boolean
     */
    public function createWsdl()
    {
        $content = $this->wsdl->getContent();
        $schemaFiles = array();
        $message = 'exceptions.wsdl.content.empty';
        $wsdlPath = $this->getWsdlPath();
        if (empty($content)) {
            $basicUserLogin = $this->wsdl->getOptionValue(ProjectCreation::getOptionField(GeneratorOptions::BASIC_LOGIN));
            $basicUserPassword = $this->wsdl->getOptionValue(ProjectCreation::getOptionField(GeneratorOptions::BASIC_PASSWORD));
            $uri = $this->wsdl->getUri();
            $file = $this->wsdl->getFile();
            if (!empty($uri)) {
                $message = 'exceptions.wsdl.uri.empty';
                $content = Utils::getContentFromUrl($uri, $basicUserLogin, $basicUserPassword);
                $wsdlPath = $uri;
            } elseif (!empty($file)) {
                if (stripos($file, 'wsdl') > 0 || stripos($file, 'xml') > 0) {
                    $content = file_get_contents($file);
                    $message = 'exceptions.wsdl.file.empty';
                } else {
                    $message = 'exceptions.wsdl.zip.empty';
                    $zip = new \ZipArchive();
                    if ($zip->open($file)) {
                        $tmpDir = sprintf('/tmp/providr-wsdl-%s/', uniqid());
                        $this->fs->mkdir($tmpDir);
                        if ($zip->extractTo($tmpDir)) {
                            $dirs = array();
                            array_push($dirs, $tmpDir);
                            while (list (, $dir) = each($dirs)) {
                                $openDir = opendir($dir);
                                if ($openDir) {
                                    $readDir = readdir($openDir);
                                    if ($readDir) {
                                        while ($readDir) {
                                            if ($readDir === '.' || $readDir === '..') {
                                                $readDir = readdir($openDir);
                                                continue;
                                            }
                                            $currentFile = realpath($dir . $readDir);
                                            if (strpos($currentFile, $tmpDir) === 0) {
                                                if (is_file($currentFile)) {
                                                    $pathInfo = pathinfo($currentFile);
                                                    if (is_array($pathInfo) && array_key_exists('extension', $pathInfo) && in_array($pathInfo['extension'], explode('|', 'xsd|wsdl|xml'))) {
                                                        if ($pathInfo['basename'] === 'xml.wsdl') {
                                                            $content = file_get_contents($currentFile);
                                                        } else {
                                                            array_push($schemaFiles, array(
                                                                'dir' => str_replace($tmpDir, '', $dir),
                                                                'name' => $pathInfo['basename'],
                                                                'content' => file_get_contents($currentFile)
                                                            ));
                                                        }
                                                    }
                                                } elseif (is_dir($currentFile)) {
                                                    array_push($dirs, $currentFile . '/');
                                                }
                                            }
                                            $readDir = readdir($openDir);
                                        }
                                        closedir($openDir);
                                    }
                                }
                            }
                            $zip->close();
                            $this->fs->remove($tmpDir);
                        } else {
                            throw new UnableToExtractWsdlArchiveException();
                        }
                    } else {
                        throw new UnableToExtractWsdlArchiveException();
                    }
                }
            } else {
                throw new EmptyWsdlContentException();
            }
        }
        if (empty($content)) {
            throw new EmptyWsdlFromUriException($message);
        }
        /**
         * Dump WSDL content
         */
        $this->fs->dumpFile($this->getWsdlPath(), $content);
        /**
         * Dump schema files
         */
        foreach ($schemaFiles as $schemaFile) {
            if (is_array($schemaFile) && array_key_exists('name', $schemaFile) && array_key_exists('content', $schemaFile)) {
                $schemaDir = sprintf('%s/%s', $this->directory, $schemaFile['dir']);
                $schemaPath = sprintf('%s/%s', $schemaDir, $schemaFile['name']);
                $this->fs->mkdir($schemaDir);
                $this->fs->dumpFile($schemaPath, $content);
            }
        }
        return $wsdlPath;
    }
}
