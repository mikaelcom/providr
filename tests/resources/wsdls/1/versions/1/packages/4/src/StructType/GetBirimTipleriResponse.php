<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetBirimTipleriResponse StructType.
 */
class GetBirimTipleriResponse extends AbstractStructBase
{
    /**
     * The GetBirimTipleriResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\BirimTipleriResponse
     */
    public $GetBirimTipleriResult;

    /**
     * Constructor method for GetBirimTipleriResponse.
     *
     * @uses GetBirimTipleriResponse::setGetBirimTipleriResult()
     *
     * @param \StructType\BirimTipleriResponse $getBirimTipleriResult
     */
    public function __construct(\StructType\BirimTipleriResponse $getBirimTipleriResult = null)
    {
        $this
            ->setGetBirimTipleriResult($getBirimTipleriResult);
    }

    /**
     * Get GetBirimTipleriResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\BirimTipleriResponse|null
     */
    public function getGetBirimTipleriResult()
    {
        return isset($this->GetBirimTipleriResult) ? $this->GetBirimTipleriResult : null;
    }

    /**
     * Set GetBirimTipleriResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\BirimTipleriResponse $getBirimTipleriResult
     *
     * @return \StructType\GetBirimTipleriResponse
     */
    public function setGetBirimTipleriResult(\StructType\BirimTipleriResponse $getBirimTipleriResult = null)
    {
        if (is_null($getBirimTipleriResult) || (is_array($getBirimTipleriResult) && empty($getBirimTipleriResult))) {
            unset($this->GetBirimTipleriResult);
        } else {
            $this->GetBirimTipleriResult = $getBirimTipleriResult;
        }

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
     * @return \StructType\GetBirimTipleriResponse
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
