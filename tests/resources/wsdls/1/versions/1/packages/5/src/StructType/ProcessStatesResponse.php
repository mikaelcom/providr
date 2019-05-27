<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ProcessStatesResponse StructType.
 */
class ProcessStatesResponse extends AbstractStructBase
{
    /**
     * The ProcessStatesResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GetStatesResponse
     */
    public $ProcessStatesResult;

    /**
     * Constructor method for ProcessStatesResponse.
     *
     * @uses ProcessStatesResponse::setProcessStatesResult()
     *
     * @param \StructType\GetStatesResponse $processStatesResult
     */
    public function __construct(\StructType\GetStatesResponse $processStatesResult = null)
    {
        $this
            ->setProcessStatesResult($processStatesResult);
    }

    /**
     * Get ProcessStatesResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GetStatesResponse|null
     */
    public function getProcessStatesResult()
    {
        return isset($this->ProcessStatesResult) ? $this->ProcessStatesResult : null;
    }

    /**
     * Set ProcessStatesResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GetStatesResponse $processStatesResult
     *
     * @return \StructType\ProcessStatesResponse
     */
    public function setProcessStatesResult(\StructType\GetStatesResponse $processStatesResult = null)
    {
        if (is_null($processStatesResult) || (is_array($processStatesResult) && empty($processStatesResult))) {
            unset($this->ProcessStatesResult);
        } else {
            $this->ProcessStatesResult = $processStatesResult;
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
     * @return \StructType\ProcessStatesResponse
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
