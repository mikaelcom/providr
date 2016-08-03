<?php
namespace AppBundle\Entity;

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
