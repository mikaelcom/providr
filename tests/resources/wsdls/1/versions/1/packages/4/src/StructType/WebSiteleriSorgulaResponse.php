<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSiteleriSorgulaResponse StructType.
 */
class WebSiteleriSorgulaResponse extends AbstractStructBase
{
    /**
     * The WebSiteleriSorgulaResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfWebSiteleriResponse
     */
    public $WebSiteleriSorgulaResult;

    /**
     * Constructor method for WebSiteleriSorgulaResponse.
     *
     * @uses WebSiteleriSorgulaResponse::setWebSiteleriSorgulaResult()
     *
     * @param \ArrayType\ArrayOfWebSiteleriResponse $webSiteleriSorgulaResult
     */
    public function __construct(\ArrayType\ArrayOfWebSiteleriResponse $webSiteleriSorgulaResult = null)
    {
        $this
            ->setWebSiteleriSorgulaResult($webSiteleriSorgulaResult);
    }

    /**
     * Get WebSiteleriSorgulaResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfWebSiteleriResponse|null
     */
    public function getWebSiteleriSorgulaResult()
    {
        return isset($this->WebSiteleriSorgulaResult) ? $this->WebSiteleriSorgulaResult : null;
    }

    /**
     * Set WebSiteleriSorgulaResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfWebSiteleriResponse $webSiteleriSorgulaResult
     *
     * @return \StructType\WebSiteleriSorgulaResponse
     */
    public function setWebSiteleriSorgulaResult(\ArrayType\ArrayOfWebSiteleriResponse $webSiteleriSorgulaResult = null)
    {
        if (is_null($webSiteleriSorgulaResult) || (is_array($webSiteleriSorgulaResult) && empty($webSiteleriSorgulaResult))) {
            unset($this->WebSiteleriSorgulaResult);
        } else {
            $this->WebSiteleriSorgulaResult = $webSiteleriSorgulaResult;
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
     * @return \StructType\WebSiteleriSorgulaResponse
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
