<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExtensionAttributes StructType
 * Meta informations extracted from the WSDL
 * - documentation: Each Type includes an ExtensionAttributes to allow for vendor-specific extensions, but the definition is out of scope of the FIMS specification. | Permitted extensions to elements that permit extensions. Attributes from other
 * namespaces are permitted. Lax processing requests that a validator checks the attributes where access to the attribute's defining schema is available. | Extension attributes should not be used where an equivalent property is available in the FIMS
 * data model. Attributes from the FIMS base namespace shall not be used. | Optional | Optional.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ExtensionAttributes extends AbstractStructBase
{
    /**
     * Constructor method for ExtensionAttributes.
     */
    public function __construct()
    {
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
     * @return \Capture\StructType\ExtensionAttributes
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
