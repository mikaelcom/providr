<?php

namespace AppBundle\Generator;

use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;

class Options extends GeneratorOptions
{
    /**
     * @return array
     */
    public function toFullArray()
    {
        return $this->options;
    }
    /**
     * @return string[]
     */
    public function displayableOptionsToArray()
    {
        $options = array();
        foreach ($this->toArray() as $index => $value) {
            if ($this->isDisplayable($index)) {
                $options[$index] = $value;
            }
        }
        return $options;
    }
    /**
     * @param string $option
     * @return boolean
     */
    public function isArray($option)
    {
        return array_key_exists($option, $this->options) && is_array($this->options[$option]['values']);
    }
    /**
     * @param string $name
     * @return boolean
     */
    public function isDisplayable($name)
    {
        return in_array($name, array(
            GeneratorOptions::CATEGORY,
            GeneratorOptions::GATHER_METHODS,
            GeneratorOptions::GENERIC_CONSTANTS_NAME,
            GeneratorOptions::GENERATE_TUTORIAL_FILE,
            GeneratorOptions::ADD_COMMENTS,
            GeneratorOptions::NAMESPACE_PREFIX,
            GeneratorOptions::VALIDATION,
            GeneratorOptions::PREFIX,
            GeneratorOptions::SUFFIX,
            GeneratorOptions::BASIC_LOGIN,
            GeneratorOptions::BASIC_PASSWORD,
            GeneratorOptions::STRUCTS_FOLDER,
            GeneratorOptions::ARRAYS_FOLDER,
            GeneratorOptions::ENUMS_FOLDER,
            GeneratorOptions::SERVICES_FOLDER,
        ), true);
    }
}
