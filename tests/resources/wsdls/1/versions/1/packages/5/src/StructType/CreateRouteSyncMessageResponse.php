<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CreateRouteSyncMessageResponse StructType.
 */
class CreateRouteSyncMessageResponse extends AbstractStructBase
{
    /**
     * The CreateRouteSyncMessageResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\CreateRouteSyncMsgResponse
     */
    public $CreateRouteSyncMessageResult;

    /**
     * Constructor method for CreateRouteSyncMessageResponse.
     *
     * @uses CreateRouteSyncMessageResponse::setCreateRouteSyncMessageResult()
     *
     * @param \StructType\CreateRouteSyncMsgResponse $createRouteSyncMessageResult
     */
    public function __construct(\StructType\CreateRouteSyncMsgResponse $createRouteSyncMessageResult = null)
    {
        $this
            ->setCreateRouteSyncMessageResult($createRouteSyncMessageResult);
    }

    /**
     * Get CreateRouteSyncMessageResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\CreateRouteSyncMsgResponse|null
     */
    public function getCreateRouteSyncMessageResult()
    {
        return isset($this->CreateRouteSyncMessageResult) ? $this->CreateRouteSyncMessageResult : null;
    }

    /**
     * Set CreateRouteSyncMessageResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\CreateRouteSyncMsgResponse $createRouteSyncMessageResult
     *
     * @return \StructType\CreateRouteSyncMessageResponse
     */
    public function setCreateRouteSyncMessageResult(\StructType\CreateRouteSyncMsgResponse $createRouteSyncMessageResult = null)
    {
        if (is_null($createRouteSyncMessageResult) || (is_array($createRouteSyncMessageResult) && empty($createRouteSyncMessageResult))) {
            unset($this->CreateRouteSyncMessageResult);
        } else {
            $this->CreateRouteSyncMessageResult = $createRouteSyncMessageResult;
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
     * @return \StructType\CreateRouteSyncMessageResponse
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
