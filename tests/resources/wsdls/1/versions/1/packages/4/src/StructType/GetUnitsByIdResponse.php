<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetUnitsByIdResponse StructType.
 */
class GetUnitsByIdResponse extends AbstractStructBase
{
    /**
     * The GetUnitsByIdResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfTreeViewNode
     */
    public $GetUnitsByIdResult;

    /**
     * Constructor method for GetUnitsByIdResponse.
     *
     * @uses GetUnitsByIdResponse::setGetUnitsByIdResult()
     *
     * @param \ArrayType\ArrayOfTreeViewNode $getUnitsByIdResult
     */
    public function __construct(\ArrayType\ArrayOfTreeViewNode $getUnitsByIdResult = null)
    {
        $this
            ->setGetUnitsByIdResult($getUnitsByIdResult);
    }

    /**
     * Get GetUnitsByIdResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfTreeViewNode|null
     */
    public function getGetUnitsByIdResult()
    {
        return isset($this->GetUnitsByIdResult) ? $this->GetUnitsByIdResult : null;
    }

    /**
     * Set GetUnitsByIdResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfTreeViewNode $getUnitsByIdResult
     *
     * @return \StructType\GetUnitsByIdResponse
     */
    public function setGetUnitsByIdResult(\ArrayType\ArrayOfTreeViewNode $getUnitsByIdResult = null)
    {
        if (is_null($getUnitsByIdResult) || (is_array($getUnitsByIdResult) && empty($getUnitsByIdResult))) {
            unset($this->GetUnitsByIdResult);
        } else {
            $this->GetUnitsByIdResult = $getUnitsByIdResult;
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
     * @return \StructType\GetUnitsByIdResponse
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
