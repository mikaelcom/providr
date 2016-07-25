<?php
namespace AppBundle\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;
use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;

/**
 * @ORM\HasLifecycleCallbacks()
 */
trait HavingOptions {
    /**
     * @var string $options
     * @ORM\Column(type="json_array")
     */
    private $options;
    /**
     * @ORM\PrePersist
     */
    public function updateOptions()
    {
        if (!is_array($this->options[GeneratorOptions::ADD_COMMENTS])) {
            if (empty($this->options[GeneratorOptions::ADD_COMMENTS])) {
                $this->options[GeneratorOptions::ADD_COMMENTS] = array();
            } else {
                $this->options[GeneratorOptions::ADD_COMMENTS] = explode("\r\n", $this->options[GeneratorOptions::ADD_COMMENTS]);
            }
        }
    }
    /**
     * @param string $name
     * @param mixed $fallback
     * @return string
     */
    public function getOptionValue($name, $fallback = null)
    {
        return is_array($this->options) && array_key_exists($name, $this->options) ? $this->options[$name] : $fallback;
    }
    /**
     * Set options
     *
     * @param string $options
     *
     * @return WsdlPackage
     */
    public function setOptions($options)
    {
        $this->options = $options;
        return $this;
    }
    /**
     * Get options
     *
     * @return string
     */
    public function getOptions()
    {
        return $this->options;
    }
}

