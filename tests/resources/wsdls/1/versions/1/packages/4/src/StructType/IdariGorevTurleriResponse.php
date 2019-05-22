<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for IdariGorevTurleriResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:IdariGorevTurleriResponse.
 */
class IdariGorevTurleriResponse extends ResponseBase
{
    /**
     * The IdariGorevTurleriDVO
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfIdariGorevTurleriDVO
     */
    public $IdariGorevTurleriDVO;

    /**
     * Constructor method for IdariGorevTurleriResponse.
     *
     * @uses IdariGorevTurleriResponse::setIdariGorevTurleriDVO()
     *
     * @param \ArrayType\ArrayOfIdariGorevTurleriDVO $idariGorevTurleriDVO
     */
    public function __construct(\ArrayType\ArrayOfIdariGorevTurleriDVO $idariGorevTurleriDVO = null)
    {
        $this
            ->setIdariGorevTurleriDVO($idariGorevTurleriDVO);
    }

    /**
     * Get IdariGorevTurleriDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfIdariGorevTurleriDVO|null
     */
    public function getIdariGorevTurleriDVO()
    {
        return isset($this->IdariGorevTurleriDVO) ? $this->IdariGorevTurleriDVO : null;
    }

    /**
     * Set IdariGorevTurleriDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfIdariGorevTurleriDVO $idariGorevTurleriDVO
     *
     * @return \StructType\IdariGorevTurleriResponse
     */
    public function setIdariGorevTurleriDVO(\ArrayType\ArrayOfIdariGorevTurleriDVO $idariGorevTurleriDVO = null)
    {
        if (is_null($idariGorevTurleriDVO) || (is_array($idariGorevTurleriDVO) && empty($idariGorevTurleriDVO))) {
            unset($this->IdariGorevTurleriDVO);
        } else {
            $this->IdariGorevTurleriDVO = $idariGorevTurleriDVO;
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
     * @return \StructType\IdariGorevTurleriResponse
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
