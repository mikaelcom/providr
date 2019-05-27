<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BMObjectType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Common representation of the content exchanged by FIMS media services, through reference to logical content objects. Note that although the current BMObject can only reference at most one logical content item, it is intended that
 * future versions of FIMS will extend BMObject to provide different kinds of content collections, such as sequences and edit decision lists.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class BMObjectType extends ResourceType
{
    /**
     * The bmContents
     * Meta informations extracted from the WSDL
     * - documentation: Logical content item that is exchanged by a FIMS media service. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\BMContentsType
     */
    public $bmContents;

    /**
     * Constructor method for BMObjectType.
     *
     * @uses BMObjectType::setBmContents()
     *
     * @param \Capture\StructType\BMContentsType $bmContents
     */
    public function __construct(\Capture\StructType\BMContentsType $bmContents = null)
    {
        $this
            ->setBmContents($bmContents);
    }

    /**
     * Get bmContents value.
     *
     * @return \Capture\StructType\BMContentsType|null
     */
    public function getBmContents()
    {
        return $this->bmContents;
    }

    /**
     * Set bmContents value.
     *
     * @param \Capture\StructType\BMContentsType $bmContents
     *
     * @return \Capture\StructType\BMObjectType
     */
    public function setBmContents(\Capture\StructType\BMContentsType $bmContents = null)
    {
        $this->bmContents = $bmContents;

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
     * @return \Capture\StructType\BMObjectType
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
