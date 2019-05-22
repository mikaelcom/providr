<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetOBSYillarResponse StructType.
 */
class GetOBSYillarResponse extends AbstractStructBase
{
    /**
     * The GetOBSYillarResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfYillarResponse
     */
    public $GetOBSYillarResult;

    /**
     * Constructor method for GetOBSYillarResponse.
     *
     * @uses GetOBSYillarResponse::setGetOBSYillarResult()
     *
     * @param \ArrayType\ArrayOfYillarResponse $getOBSYillarResult
     */
    public function __construct(\ArrayType\ArrayOfYillarResponse $getOBSYillarResult = null)
    {
        $this
            ->setGetOBSYillarResult($getOBSYillarResult);
    }

    /**
     * Get GetOBSYillarResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfYillarResponse|null
     */
    public function getGetOBSYillarResult()
    {
        return isset($this->GetOBSYillarResult) ? $this->GetOBSYillarResult : null;
    }

    /**
     * Set GetOBSYillarResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfYillarResponse $getOBSYillarResult
     *
     * @return \StructType\GetOBSYillarResponse
     */
    public function setGetOBSYillarResult(\ArrayType\ArrayOfYillarResponse $getOBSYillarResult = null)
    {
        if (is_null($getOBSYillarResult) || (is_array($getOBSYillarResult) && empty($getOBSYillarResult))) {
            unset($this->GetOBSYillarResult);
        } else {
            $this->GetOBSYillarResult = $getOBSYillarResult;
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
     * @return \StructType\GetOBSYillarResponse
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
