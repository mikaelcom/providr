<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for OdemeYapResponse StructType.
 */
class OdemeYapResponse extends AbstractStructBase
{
    /**
     * The OdemeYapResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\ReturnObjectValueOfstring
     */
    public $OdemeYapResult;

    /**
     * Constructor method for OdemeYapResponse.
     *
     * @uses OdemeYapResponse::setOdemeYapResult()
     *
     * @param \StructType\ReturnObjectValueOfstring $odemeYapResult
     */
    public function __construct(\StructType\ReturnObjectValueOfstring $odemeYapResult = null)
    {
        $this
            ->setOdemeYapResult($odemeYapResult);
    }

    /**
     * Get OdemeYapResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\ReturnObjectValueOfstring|null
     */
    public function getOdemeYapResult()
    {
        return isset($this->OdemeYapResult) ? $this->OdemeYapResult : null;
    }

    /**
     * Set OdemeYapResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\ReturnObjectValueOfstring $odemeYapResult
     *
     * @return \StructType\OdemeYapResponse
     */
    public function setOdemeYapResult(\StructType\ReturnObjectValueOfstring $odemeYapResult = null)
    {
        if (is_null($odemeYapResult) || (is_array($odemeYapResult) && empty($odemeYapResult))) {
            unset($this->OdemeYapResult);
        } else {
            $this->OdemeYapResult = $odemeYapResult;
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
     * @return \StructType\OdemeYapResponse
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
