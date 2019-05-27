<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for serviceDescription StructType
 * Meta informations extracted from the WSDL
 * - documentation: Service-specific description of the capabilities offered by the service. The transfer, transcode and capture services defined alongside the original FIMS framework have service descriptions provided and, if used, it is recommended
 * that these are embedded here. | Not applicable | Optional.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ServiceDescription extends AbstractStructBase
{
    /**
     * The any.
     *
     * @var \DOMDocument
     */
    public $any;

    /**
     * Constructor method for serviceDescription.
     *
     * @uses ServiceDescription::setAny()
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
     * @uses \Capture\StructType\ServiceDescription::setAny()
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
     * @return \Capture\StructType\ServiceDescription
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
     * @return \Capture\StructType\ServiceDescription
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
