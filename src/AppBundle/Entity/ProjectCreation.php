<?php
namespace AppBundle\Entity;

use Symfony\Component\Validator\Constraints as Assert;
use AppBundle\Validator\Constraints;

/**
 *
 */
class ProjectCreation extends VersionCreation
{
    /**
     * @Assert\NotBlank(message="project.name")
     * @var string
     */
    public $name;
    /**
     * @var bool
     */
    public $updateDetection = false;
    /**
     * @Assert\Url(message="project.uri.invalid")
     * @Constraints\NoLocalhost(message="project.uri.localhost")
     * @Constraints\NoWindows(description="project.uri.windows.description",operation="project.uri.windows.operation")
     * @var string
     */
    public $uri;
    /**
     * @return Wsdl
     */
    public function hydrateWsdl()
    {
        $wsdl = new Wsdl();
        $wsdl->setName($this->name)
            ->setUpdateDetection($this->updateDetection)
            ->setOptions($this->optionsToArray());
        if (!empty($this->uri)) {
            $wsdl->setUri($this->uri);
        } elseif (!empty($this->content)) {
            $wsdl->setContent($this->content);
        } elseif (!empty($this->file)) {
            $wsdl->setFile($this->file);
        }
        return $wsdl;
    }
}
