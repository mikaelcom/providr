<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SetAvoidFavorRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:SetAvoidFavorRequest.
 */
class SetAvoidFavorRequest extends AbstractStructBase
{
    /**
     * The Header
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RequestHeader
     */
    public $Header;
    /**
     * The Body
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\SetAvoidFavorRequestBody
     */
    public $Body;

    /**
     * Constructor method for SetAvoidFavorRequest.
     *
     * @uses SetAvoidFavorRequest::setHeader()
     * @uses SetAvoidFavorRequest::setBody()
     *
     * @param \StructType\RequestHeader            $header
     * @param \StructType\SetAvoidFavorRequestBody $body
     */
    public function __construct(\StructType\RequestHeader $header = null, \StructType\SetAvoidFavorRequestBody $body = null)
    {
        $this
            ->setHeader($header)
            ->setBody($body);
    }

    /**
     * Get Header value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RequestHeader|null
     */
    public function getHeader()
    {
        return isset($this->Header) ? $this->Header : null;
    }

    /**
     * Set Header value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\RequestHeader $header
     *
     * @return \StructType\SetAvoidFavorRequest
     */
    public function setHeader(\StructType\RequestHeader $header = null)
    {
        if (is_null($header) || (is_array($header) && empty($header))) {
            unset($this->Header);
        } else {
            $this->Header = $header;
        }

        return $this;
    }

    /**
     * Get Body value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\SetAvoidFavorRequestBody|null
     */
    public function getBody()
    {
        return isset($this->Body) ? $this->Body : null;
    }

    /**
     * Set Body value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\SetAvoidFavorRequestBody $body
     *
     * @return \StructType\SetAvoidFavorRequest
     */
    public function setBody(\StructType\SetAvoidFavorRequestBody $body = null)
    {
        if (is_null($body) || (is_array($body) && empty($body))) {
            unset($this->Body);
        } else {
            $this->Body = $body;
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
     * @return \StructType\SetAvoidFavorRequest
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
