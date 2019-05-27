<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AboutServiceResponse StructType.
 */
class AboutServiceResponse extends AbstractStructBase
{
    /**
     * The AboutServiceResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\Response
     */
    public $AboutServiceResult;

    /**
     * Constructor method for AboutServiceResponse.
     *
     * @uses AboutServiceResponse::setAboutServiceResult()
     *
     * @param \StructType\Response $aboutServiceResult
     */
    public function __construct(\StructType\Response $aboutServiceResult = null)
    {
        $this
            ->setAboutServiceResult($aboutServiceResult);
    }

    /**
     * Get AboutServiceResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\Response|null
     */
    public function getAboutServiceResult()
    {
        return isset($this->AboutServiceResult) ? $this->AboutServiceResult : null;
    }

    /**
     * Set AboutServiceResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\Response $aboutServiceResult
     *
     * @return \StructType\AboutServiceResponse
     */
    public function setAboutServiceResult(\StructType\Response $aboutServiceResult = null)
    {
        if (is_null($aboutServiceResult) || (is_array($aboutServiceResult) && empty($aboutServiceResult))) {
            unset($this->AboutServiceResult);
        } else {
            $this->AboutServiceResult = $aboutServiceResult;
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
     * @return \StructType\AboutServiceResponse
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
