<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for InnerFaultType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Additional description of the lower-level errors.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class InnerFaultType extends AbstractStructBase
{
    /**
     * The code
     * Meta informations extracted from the WSDL
     * - documentation: Lower-level error code. This can be any value that is relevant to the appropriate subsystem | Not applicable | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $code;
    /**
     * The description
     * Meta informations extracted from the WSDL
     * - documentation: Description of lower-level error code. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $description;
    /**
     * The detail
     * Meta informations extracted from the WSDL
     * - documentation: This optional field can provide a detailed description of the lower-level error. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $detail;

    /**
     * Constructor method for InnerFaultType.
     *
     * @uses InnerFaultType::setCode()
     * @uses InnerFaultType::setDescription()
     * @uses InnerFaultType::setDetail()
     *
     * @param string $code
     * @param string $description
     * @param string $detail
     */
    public function __construct($code = null, $description = null, $detail = null)
    {
        $this
            ->setCode($code)
            ->setDescription($description)
            ->setDetail($detail);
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
     * @param string $code
     *
     * @return \Capture\StructType\InnerFaultType
     */
    public function setCode($code = null)
    {
        // validation for constraint: string
        if (!is_null($code) && !is_string($code)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($code)), __LINE__);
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
     * @return \Capture\StructType\InnerFaultType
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
     * @return \Capture\StructType\InnerFaultType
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \Capture\StructType\InnerFaultType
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
