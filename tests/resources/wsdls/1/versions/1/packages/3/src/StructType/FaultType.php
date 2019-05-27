<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for FaultType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Details of a fault. This type can be extended by each service to provide additional error codes.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class FaultType extends AbstractStructBase
{
    /**
     * The code
     * Meta informations extracted from the WSDL
     * - documentation: The error code specified in ErrorCodeType. | In the case of service-specific errors, "EXT_S00_0000" shall be set, and the specific error code shal be set in the child class "extendedErrorCode" field. | Not applicable | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $code;
    /**
     * The description
     * Meta informations extracted from the WSDL
     * - documentation: An optional description of the error. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $description;
    /**
     * The detail
     * Meta informations extracted from the WSDL
     * - documentation: This optional field can provide a detailed description of the error. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $detail;
    /**
     * The innerFault
     * Meta informations extracted from the WSDL
     * - documentation: Additional description of the lower-level errors. | Not applicable | Optional
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\InnerFaultType[]
     */
    public $innerFault;

    /**
     * Constructor method for FaultType.
     *
     * @uses FaultType::setCode()
     * @uses FaultType::setDescription()
     * @uses FaultType::setDetail()
     * @uses FaultType::setInnerFault()
     *
     * @param string                               $code
     * @param string                               $description
     * @param string                               $detail
     * @param \Capture\StructType\InnerFaultType[] $innerFault
     */
    public function __construct($code = null, $description = null, $detail = null, array $innerFault = [])
    {
        $this
            ->setCode($code)
            ->setDescription($description)
            ->setDetail($detail)
            ->setInnerFault($innerFault);
    }

    /**
     * Get code value.
     *
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set code value.
     *
     * @uses \Capture\EnumType\ErrorCodeType::valueIsValid()
     * @uses \Capture\EnumType\ErrorCodeType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $code
     *
     * @return \Capture\StructType\FaultType
     */
    public function setCode($code = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\ErrorCodeType::valueIsValid($code)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $code, implode(', ', \Capture\EnumType\ErrorCodeType::getValidValues())), __LINE__);
        }
        $this->code = $code;

        return $this;
    }

    /**
     * Get description value.
     *
     * @return string|null
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set description value.
     *
     * @param string $description
     *
     * @return \Capture\StructType\FaultType
     */
    public function setDescription($description = null)
    {
        // validation for constraint: string
        if (!is_null($description) && !is_string($description)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($description)), __LINE__);
        }
        $this->description = $description;

        return $this;
    }

    /**
     * Get detail value.
     *
     * @return string|null
     */
    public function getDetail()
    {
        return $this->detail;
    }

    /**
     * Set detail value.
     *
     * @param string $detail
     *
     * @return \Capture\StructType\FaultType
     */
    public function setDetail($detail = null)
    {
        // validation for constraint: string
        if (!is_null($detail) && !is_string($detail)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($detail)), __LINE__);
        }
        $this->detail = $detail;

        return $this;
    }

    /**
     * Get innerFault value.
     *
     * @return \Capture\StructType\InnerFaultType[]|null
     */
    public function getInnerFault()
    {
        return $this->innerFault;
    }

    /**
     * Set innerFault value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\InnerFaultType[] $innerFault
     *
     * @return \Capture\StructType\FaultType
     */
    public function setInnerFault(array $innerFault = [])
    {
        foreach ($innerFault as $faultTypeInnerFaultItem) {
            // validation for constraint: itemType
            if (!$faultTypeInnerFaultItem instanceof \Capture\StructType\InnerFaultType) {
                throw new \InvalidArgumentException(sprintf('The innerFault property can only contain items of \Capture\StructType\InnerFaultType, "%s" given', is_object($faultTypeInnerFaultItem) ? get_class($faultTypeInnerFaultItem) : gettype($faultTypeInnerFaultItem)), __LINE__);
            }
        }
        $this->innerFault = $innerFault;

        return $this;
    }

    /**
     * Add item to innerFault value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\InnerFaultType $item
     *
     * @return \Capture\StructType\FaultType
     */
    public function addToInnerFault(\Capture\StructType\InnerFaultType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\InnerFaultType) {
            throw new \InvalidArgumentException(sprintf('The innerFault property can only contain items of \Capture\StructType\InnerFaultType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->innerFault[] = $item;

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
     * @return \Capture\StructType\FaultType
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
