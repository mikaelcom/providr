<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetBirimByIDResponse StructType.
 */
class GetBirimByIDResponse extends AbstractStructBase
{
    /**
     * The GetBirimByIDResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GetBirimSearchResponse
     */
    public $GetBirimByIDResult;

    /**
     * Constructor method for GetBirimByIDResponse.
     *
     * @uses GetBirimByIDResponse::setGetBirimByIDResult()
     *
     * @param \StructType\GetBirimSearchResponse $getBirimByIDResult
     */
    public function __construct(\StructType\GetBirimSearchResponse $getBirimByIDResult = null)
    {
        $this
            ->setGetBirimByIDResult($getBirimByIDResult);
    }

    /**
     * Get GetBirimByIDResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GetBirimSearchResponse|null
     */
    public function getGetBirimByIDResult()
    {
        return isset($this->GetBirimByIDResult) ? $this->GetBirimByIDResult : null;
    }

    /**
     * Set GetBirimByIDResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GetBirimSearchResponse $getBirimByIDResult
     *
     * @return \StructType\GetBirimByIDResponse
     */
    public function setGetBirimByIDResult(\StructType\GetBirimSearchResponse $getBirimByIDResult = null)
    {
        if (is_null($getBirimByIDResult) || (is_array($getBirimByIDResult) && empty($getBirimByIDResult))) {
            unset($this->GetBirimByIDResult);
        } else {
            $this->GetBirimByIDResult = $getBirimByIDResult;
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
     * @return \StructType\GetBirimByIDResponse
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
