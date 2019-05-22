<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DescriptionType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Description of a logical content, containing descriptive metadata. Descriptive metadata is attached using the proposed core XML description based on EBUCore or using the schema "any" facility supported by all resources. | Description
 * of a logical content, containing core descriptive metadata based on EBUCore. | Optional | Optional.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class DescriptionType_1 extends ResourceType
{
    /**
     * The bmContentDescription
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * - ref: desc:bmContentDescription.
     *
     * @var \Capture\StructType\BmContentDescriptionType
     */
    public $bmContentDescription;

    /**
     * Constructor method for DescriptionType.
     *
     * @uses DescriptionType_1::setBmContentDescription()
     *
     * @param \Capture\StructType\BmContentDescriptionType $bmContentDescription
     */
    public function __construct(\Capture\StructType\BmContentDescriptionType $bmContentDescription = null)
    {
        $this
            ->setBmContentDescription($bmContentDescription);
    }

    /**
     * Get bmContentDescription value.
     *
     * @return \Capture\StructType\BmContentDescriptionType|null
     */
    public function getBmContentDescription()
    {
        return $this->bmContentDescription;
    }

    /**
     * Set bmContentDescription value.
     *
     * @param \Capture\StructType\BmContentDescriptionType $bmContentDescription
     *
     * @return \Capture\StructType\DescriptionType_1
     */
    public function setBmContentDescription(\Capture\StructType\BmContentDescriptionType $bmContentDescription = null)
    {
        $this->bmContentDescription = $bmContentDescription;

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
     * @return \Capture\StructType\DescriptionType_1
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
