<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for EpostaDigerListeleResponse StructType.
 */
class EpostaDigerListeleResponse extends AbstractStructBase
{
    /**
     * The EpostaDigerListeleResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfEpostaDigerResponse
     */
    public $EpostaDigerListeleResult;

    /**
     * Constructor method for EpostaDigerListeleResponse.
     *
     * @uses EpostaDigerListeleResponse::setEpostaDigerListeleResult()
     *
     * @param \ArrayType\ArrayOfEpostaDigerResponse $epostaDigerListeleResult
     */
    public function __construct(\ArrayType\ArrayOfEpostaDigerResponse $epostaDigerListeleResult = null)
    {
        $this
            ->setEpostaDigerListeleResult($epostaDigerListeleResult);
    }

    /**
     * Get EpostaDigerListeleResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfEpostaDigerResponse|null
     */
    public function getEpostaDigerListeleResult()
    {
        return isset($this->EpostaDigerListeleResult) ? $this->EpostaDigerListeleResult : null;
    }

    /**
     * Set EpostaDigerListeleResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfEpostaDigerResponse $epostaDigerListeleResult
     *
     * @return \StructType\EpostaDigerListeleResponse
     */
    public function setEpostaDigerListeleResult(\ArrayType\ArrayOfEpostaDigerResponse $epostaDigerListeleResult = null)
    {
        if (is_null($epostaDigerListeleResult) || (is_array($epostaDigerListeleResult) && empty($epostaDigerListeleResult))) {
            unset($this->EpostaDigerListeleResult);
        } else {
            $this->EpostaDigerListeleResult = $epostaDigerListeleResult;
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
     * @return \StructType\EpostaDigerListeleResponse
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
