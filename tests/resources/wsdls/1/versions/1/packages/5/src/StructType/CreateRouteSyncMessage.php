<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CreateRouteSyncMessage StructType.
 */
class CreateRouteSyncMessage extends AbstractStructBase
{
    /**
     * The Request
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\CreateRouteSyncMsgRequest
     */
    public $Request;

    /**
     * Constructor method for CreateRouteSyncMessage.
     *
     * @uses CreateRouteSyncMessage::setRequest()
     *
     * @param \StructType\CreateRouteSyncMsgRequest $request
     */
    public function __construct(\StructType\CreateRouteSyncMsgRequest $request = null)
    {
        $this
            ->setRequest($request);
    }

    /**
     * Get Request value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\CreateRouteSyncMsgRequest|null
     */
    public function getRequest()
    {
        return isset($this->Request) ? $this->Request : null;
    }

    /**
     * Set Request value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\CreateRouteSyncMsgRequest $request
     *
     * @return \StructType\CreateRouteSyncMessage
     */
    public function setRequest(\StructType\CreateRouteSyncMsgRequest $request = null)
    {
        if (is_null($request) || (is_array($request) && empty($request))) {
            unset($this->Request);
        } else {
            $this->Request = $request;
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
     * @return \StructType\CreateRouteSyncMessage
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
