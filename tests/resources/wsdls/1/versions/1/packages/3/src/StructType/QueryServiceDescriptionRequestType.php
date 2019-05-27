<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for QueryServiceDescriptionRequestType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Provides a mechanism to query Service Description.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class QueryServiceDescriptionRequestType extends AbstractStructBase
{
    /**
     * The responseType
     * Meta informations extracted from the WSDL
     * - default: value
     * - use: optional.
     *
     * @var string
     */
    public $responseType;

    /**
     * Constructor method for QueryServiceDescriptionRequestType.
     *
     * @uses QueryServiceDescriptionRequestType::setResponseType()
     *
     * @param string $responseType
     */
    public function __construct($responseType = 'value')
    {
        $this
            ->setResponseType($responseType);
    }

    /**
     * Get responseType value.
     *
     * @return string|null
     */
    public function getResponseType()
    {
        return $this->responseType;
    }

    /**
     * Set responseType value.
     *
     * @param string $responseType
     *
     * @return \Capture\StructType\QueryServiceDescriptionRequestType
     */
    public function setResponseType($responseType = 'value')
    {
        // validation for constraint: string
        if (!is_null($responseType) && !is_string($responseType)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($responseType)), __LINE__);
        }
        $this->responseType = $responseType;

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
     * @return \Capture\StructType\QueryServiceDescriptionRequestType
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
