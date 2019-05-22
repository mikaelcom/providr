<?php

namespace App\File\Traits;

use WsdlToPhp\PackageGenerator\Generator\Utils;
use App\Exception\UnableToExtractWsdlArchiveException;
use App\Exception\EmptyWsdlContentException;
use App\Exception\EmptyWsdlFromUriException;
use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;
use Symfony\Component\Finder\Finder;
use App\Entity\Wsdl;
use ZipArchive;

trait WsdlFileable
{
    /**
     * @var Wsdl
     */
    protected $wsdl;

    /**
     * @return bool
     */
    public function wsdlExists()
    {
        return $this->exists($this->getWsdlPath());
    }

    /**
     * @throws UndefinedPropertyException
     *
     * @return string
     */
    public function getWsdlPath()
    {
        return sprintf('%s/main.wsdl', $this->getWsdlDir());
    }

    /**
     * @return string
     */
    public function getWsdlContent()
    {
        return $this->wsdlExists() ? $this->getFile($this->getWsdlPath())->getContent() : null;
    }

    /**
     * @return string|null
     */
    public function getWsdlContentFromUri()
    {
        $uri = $this->wsdl->getUri();
        if (empty($uri)) {
            return null;
        }

        return Utils::getContentFromUrl($uri, $this->wsdl->getOptionValue(GeneratorOptions::BASIC_LOGIN), $this->wsdl->getOptionValue(GeneratorOptions::BASIC_PASSWORD));
    }

    /**
     * @throws UnableToExtractWsdlArchiveException
     * @throws EmptyWsdlContentException
     * @throws EmptyWsdlFromUriException
     * @throws IOException                         if the file cannot be written to
     *
     * @return bool
     */
    public function createWsdl()
    {
        $content = $this->wsdl->getContent();
        $schemas = [];
        $message = 'exceptions.wsdl.content.empty';
        $wsdlPath = $this->getWsdlPath();
        if (empty($content)) {
            $uri = $this->wsdl->getUri();
            $file = $this->wsdl->getFile();
            if (!empty($uri)) {
                $message = 'exceptions.wsdl.uri.empty';
                $content = $this->getWsdlContentFromUri();
                $wsdlPath = $uri;
            } elseif (!empty($file)) {
                if (stripos($file, 'wsdl') > 0 || stripos($file, 'xml') > 0) {
                    $content = file_get_contents($file);
                    $message = 'exceptions.wsdl.file.empty';
                } else {
                    $message = 'exceptions.wsdl.zip.empty';
                    $zip = new ZipArchive();
                    if ($zip->open($file)) {
                        $tmpDir = sprintf('/tmp/providr-wsdl-%s/', uniqid());
                        $this->fs->mkdir($tmpDir);
                        if ($zip->extractTo($tmpDir)) {
                            /**
                             * Get Wsdl.
                             */
                            $wsdlFinder = new Finder();
                            $wsdlFiles = $wsdlFinder->in($tmpDir)->name('xml.wsdl')->files();
                            if (1 === $wsdlFiles->count()) {
                                foreach ($wsdlFiles as $wsdlFile) {
                                    $content = $wsdlFile->getContents();
                                }
                                /**
                                 * Get schemas.
                                 */
                                $schemaFinder = new Finder();
                                $schemaFiles = $schemaFinder->in($tmpDir)
                                    ->name('*.xsd')
                                    ->name('*.xml')
                                    ->name('*.wsdl')
                                    ->files();
                                foreach ($schemaFiles as $schemaFile) {
                                    if ('xml.wsdl' !== $schemaFile->getBasename()) {
                                        $schemas[] = [
                                            'name' => $schemaFile->getBasename(),
                                            'content' => $schemaFile->getContents(),
                                            'dir' => $schemaFile->getRelativePath(),
                                        ];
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
        /*
         * Dump WSDL content
         */
        $this->fs->dumpFile($this->getWsdlPath(), $content);
        /*
         * Dump schema files
         */
        foreach ($schemas as $schemaFile) {
            if (is_array($schemaFile) && array_key_exists('name', $schemaFile) && array_key_exists('content', $schemaFile)) {
                $schemaDir = sprintf('%s/%s', $this->getWsdlDir(), $schemaFile['dir']);
                $schemaPath = sprintf('%s/%s', $schemaDir, $schemaFile['name']);
                $this->fs->mkdir($schemaDir);
                $this->fs->dumpFile($schemaPath, $schemaFile['content']);
            }
        }

        return $wsdlPath;
    }
}
