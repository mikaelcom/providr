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
        $version->setName($wsdl->getName())
            ->setOptions($this->optionsToArray())
            ->setNumber($wsdl->getVersions()
            ->count() + 1)
            ->setWsdl($wsdl);
        if (!empty($this->content)) {
            $version->setContent($this->content);
        } elseif (!empty($this->file)) {
            $version->setFile($this->file);
        }
        return $version;
    }
}
