<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CaptureFaultType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Fault information for the capture media service. It extends the base FaultType with a complementary extended code that allows service-specific error codes to be included if needed. | If an exception is generated when the capture
 * request message is submitted to the service, it shall respond with a message based on the CaptureFaultType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class CaptureFaultType extends FaultType
{
    /**
     * The extendedCode
     * Meta informations extracted from the WSDL
     * - documentation: Extended error code for the capture fault. | This element shall be set if the service needs to provide service-specific error codes which are not specified in the fault 'code'; element. In this case, the code element shall be set to
     * 'EXT_S00_0000' and the extendedCode shall be set to one of the codes described in CaptureErrorCodeType. If the 'code' element is set to any other value than 'EXT_S00_0000' then this element shall not be set. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $extendedCode;

    /**
     * Constructor method for CaptureFaultType.
     *
     * @uses CaptureFaultType::setExtendedCode()
     *
     * @param string $extendedCode
     */
    public function __construct($extendedCode = null)
    {
        $this
            ->setExtendedCode($extendedCode);
    }

    /**
     * Get extendedCode value.
     *
     * @return string|null
     */
    public function getExtendedCode()
    {
        return $this->extendedCode;
    }

    /**
     * Set extendedCode value.
     *
     * @uses \Capture\EnumType\CaptureErrorCodeType::valueIsValid()
     * @uses \Capture\EnumType\CaptureErrorCodeType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $extendedCode
     *
     * @return \Capture\StructType\CaptureFaultType
     */
    public function setExtendedCode($extendedCode = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\CaptureErrorCodeType::valueIsValid($extendedCode)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $extendedCode, implode(', ', \Capture\EnumType\CaptureErrorCodeType::getValidValues())), __LINE__);
        }
        $this->extendedCode = $extendedCode;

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
     * @return \Capture\StructType\CaptureFaultType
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
