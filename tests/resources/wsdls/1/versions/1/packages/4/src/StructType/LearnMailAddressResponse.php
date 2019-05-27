<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for LearnMailAddressResponse StructType.
 */
class LearnMailAddressResponse extends AbstractStructBase
{
    /**
     * The LearnMailAddressResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\NotificationResponse
     */
    public $LearnMailAddressResult;

    /**
     * Constructor method for LearnMailAddressResponse.
     *
     * @uses LearnMailAddressResponse::setLearnMailAddressResult()
     *
     * @param \StructType\NotificationResponse $learnMailAddressResult
     */
    public function __construct(\StructType\NotificationResponse $learnMailAddressResult = null)
    {
        $this
            ->setLearnMailAddressResult($learnMailAddressResult);
    }

    /**
     * Get LearnMailAddressResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\NotificationResponse|null
     */
    public function getLearnMailAddressResult()
    {
        return isset($this->LearnMailAddressResult) ? $this->LearnMailAddressResult : null;
    }

    /**
     * Set LearnMailAddressResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\NotificationResponse $learnMailAddressResult
     *
     * @return \StructType\LearnMailAddressResponse
     */
    public function setLearnMailAddressResult(\StructType\NotificationResponse $learnMailAddressResult = null)
    {
        if (is_null($learnMailAddressResult) || (is_array($learnMailAddressResult) && empty($learnMailAddressResult))) {
            unset($this->LearnMailAddressResult);
        } else {
            $this->LearnMailAddressResult = $learnMailAddressResult;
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
     * @return \StructType\LearnMailAddressResponse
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
