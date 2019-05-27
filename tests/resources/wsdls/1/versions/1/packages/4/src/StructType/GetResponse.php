<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetResponse StructType.
 */
class GetResponse extends AbstractStructBase
{
    /**
     * The GetResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\TreePageItem
     */
    public $GetResult;

    /**
     * Constructor method for GetResponse.
     *
     * @uses GetResponse::setGetResult()
     *
     * @param \StructType\TreePageItem $getResult
     */
    public function __construct(\StructType\TreePageItem $getResult = null)
    {
        $this
            ->setGetResult($getResult);
    }

    /**
     * Get GetResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\TreePageItem|null
     */
    public function getGetResult()
    {
        return isset($this->GetResult) ? $this->GetResult : null;
    }

    /**
     * Set GetResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\TreePageItem $getResult
     *
     * @return \StructType\GetResponse
     */
    public function setGetResult(\StructType\TreePageItem $getResult = null)
    {
        if (is_null($getResult) || (is_array($getResult) && empty($getResult))) {
            unset($this->GetResult);
        } else {
            $this->GetResult = $getResult;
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
     * @return \StructType\GetResponse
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
