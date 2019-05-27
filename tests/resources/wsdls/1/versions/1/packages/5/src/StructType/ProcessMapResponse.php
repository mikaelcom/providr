<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ProcessMapResponse StructType.
 */
class ProcessMapResponse extends AbstractStructBase
{
    /**
     * The ProcessMapResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\MapRoutesResponse
     */
    public $ProcessMapResult;

    /**
     * Constructor method for ProcessMapResponse.
     *
     * @uses ProcessMapResponse::setProcessMapResult()
     *
     * @param \StructType\MapRoutesResponse $processMapResult
     */
    public function __construct(\StructType\MapRoutesResponse $processMapResult = null)
    {
        $this
            ->setProcessMapResult($processMapResult);
    }

    /**
     * Get ProcessMapResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\MapRoutesResponse|null
     */
    public function getProcessMapResult()
    {
        return isset($this->ProcessMapResult) ? $this->ProcessMapResult : null;
    }

    /**
     * Set ProcessMapResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\MapRoutesResponse $processMapResult
     *
     * @return \StructType\ProcessMapResponse
     */
    public function setProcessMapResult(\StructType\MapRoutesResponse $processMapResult = null)
    {
        if (is_null($processMapResult) || (is_array($processMapResult) && empty($processMapResult))) {
            unset($this->ProcessMapResult);
        } else {
            $this->ProcessMapResult = $processMapResult;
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
     * @return \StructType\ProcessMapResponse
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
