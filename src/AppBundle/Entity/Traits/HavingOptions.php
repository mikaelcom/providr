<?php
namespace AppBundle\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;
use AppBundle\Generator\Options;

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
    public function prePersistUpdateOptions()
    {
        if (!is_array($this->options[Options::ADD_COMMENTS])) {
            if (empty($this->options[Options::ADD_COMMENTS])) {
                $this->options[Options::ADD_COMMENTS] = array();
            } else {
                $this->options[Options::ADD_COMMENTS] = explode("\r\n", $this->options[Options::ADD_COMMENTS]);
            }
        }
    }
    /**
     * @ORM\PostLoad
     */
    public function postLoadUpdateOptions()
    {
        if (is_array($this->options[Options::ADD_COMMENTS]) && count($this->options[Options::ADD_COMMENTS]) > 0) {
            $comments = array();
            foreach ($this->options[Options::ADD_COMMENTS] as $index => $value) {
                if (is_numeric($index) && strpos($value, ':') > 0) {
                    list ($tag, $val) = explode(':', $value);
                    $comments[$tag] = $val;
                } else {
                    $comments[$index] = $value;
                }
            }
            $this->options[Options::ADD_COMMENTS] = $comments;
        }
    }
    /**
     * @param string $name
     * @param mixed $fallback
     * @return string
     */
    public function getOptionValue($name, $fallback = null)
    {
        if (is_array($this->options) && array_key_exists($name, $this->options)) {
            $value = $this->options[$name];
            switch ($name) {
                case Options::ADD_COMMENTS:
                    if (is_array($value) && !empty($value)) {
                        $newValue = array();
                        foreach ($value as $index => $string) {
                            $newValue[] = sprintf('%s: %s', $index, trim($string));
                        }
                        $value = implode("\n", $newValue);
                    }
                    break;
            }
            return $value;
        }
        return $fallback;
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

