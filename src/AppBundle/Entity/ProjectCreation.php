<?php

namespace AppBundle\Entity;

use Symfony\Component\Validator\Constraints as Assert;

/**
 *
 */
class ProjectCreation extends VersionCreation
{
    /**
     * @var bool
     */
    public $updateDetection = false;
    /**
     * @Assert\NotBlank()
     * @Assert\NotNull()
     * @var bool
     */
    public $mode = Wsdl::MODE_PUBLIC;
    /**
     * @return Wsdl
     */
    public function hydrateWsdl()
    {
        $wsdl = new Wsdl();
        $wsdl->setName($this->name)->setUpdateDetection($this->updateDetection)->setOptions($this->optionsToArray())->setMode($this->mode);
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
