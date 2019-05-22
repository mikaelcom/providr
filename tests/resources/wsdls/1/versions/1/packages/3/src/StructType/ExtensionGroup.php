<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExtensionGroup StructType
 * Meta informations extracted from the WSDL
 * - documentation: Each Type includes an ExtensionGroup to allow for vendor-specific extensions, but the definition is out of scope of the FIMS specification. | Any number of extension elements from an external namespace. The lax processing model
 * indicates that if the schema for the extension elements is known, then they should be validated. If the schema is not known, no error will be generated. Extension nodes must be the last element in a sequence of a non-abstract type. | Optional |
 * Optional.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ExtensionGroup extends AbstractStructBase
{
    /**
     * The any.
     *
     * @var \DOMDocument
     */
    public $any;

    /**
     * Constructor method for ExtensionGroup.
     *
     * @uses ExtensionGroup::setAny()
     *
     * @param \DOMDocument $any
     */
    public function __construct(\DOMDocument $any = null)
    {
        $this
            ->setAny($any);
    }

    /**
     * Get any value.
     *
     * @uses \DOMDocument::loadXML()
     * @uses \DOMDocument::hasChildNodes()
     * @uses \DOMDocument::saveXML()
     * @uses \DOMNode::item()
     * @uses \Capture\StructType\ExtensionGroup::setAny()
     *
     * @param bool $asString true: returns XML string, false: returns \DOMDocument
     *
     * @return \DOMDocument|null
     */
    public function getAny($asString = true)
    {
        if (!empty($this->any) && !($this->any instanceof \DOMDocument)) {
            $dom = new \DOMDocument('1.0', 'UTF-8');
            $dom->formatOutput = true;
            if ($dom->loadXML($this->any)) {
                $this->setAny($dom);
            }
            unset($dom);
        }

        return ($asString && ($this->any instanceof \DOMDocument) && $this->any->hasChildNodes()) ? $this->any->saveXML($this->any->childNodes->item(0)) : $this->any;
    }

    /**
     * Set any value.
     *
     * @param \DOMDocument $any
     *
     * @return \Capture\StructType\ExtensionGroup
     */
    public function setAny(\DOMDocument $any = null)
    {
        $this->any = $any;

        return $this;
    }

    /**
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \Capture\StructType\ExtensionGroup
     */
    public static function __set_state(array $array)
    {
        return parent::__set_state($array);
    }

    /**
     * Method returning the class name.
     *
     * @return string __CLASS__
     */
    public function __toString()
    {
        return __CLASS__;
    }
}
