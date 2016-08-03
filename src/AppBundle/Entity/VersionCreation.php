<?php
namespace AppBundle\Entity;

use Symfony\Component\Validator\Constraints as Assert;
use AppBundle\Validator\Constraints;

/**
 *
 */
class VersionCreation extends PackageCreation
{
    /**
     * @Assert\Url(message="project.uri.invalid")
     * @Constraints\NoLocalhost(message="project.uri.localhost")
     * @Constraints\NoWindows(description="project.uri.windows.description",operation="project.uri.windows.operation")
     * @var string
     */
    public $uri;
    /**
     * @Constraints\Xml
     * @var string
     */
    public $content;
    /**
     * @Assert\File(mimeTypes={"application/xml","application/zip"})
     * @var string $file
     */
    public $file;
    /**
     * @param Wsdl $wsdl
     * @return Wsdl
     */
    public function hydrateVersion(Wsdl $wsdl)
    {
        $version = new WsdlVersion();
        $version->setName($this->name)
            ->setOptions($this->optionsToArray())
            ->setWsdl($wsdl);
        if (!empty($this->uri)) {
            $version->setUri($this->uri);
        } elseif (!empty($this->content)) {
            $version->setContent($this->content);
        } elseif (!empty($this->file)) {
            $version->setFile($this->file);
        }
        return $version;
    }
}
