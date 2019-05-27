<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetGorevlendirmePersonelResponse StructType.
 */
class GetGorevlendirmePersonelResponse extends AbstractStructBase
{
    /**
     * The GetGorevlendirmePersonelResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GorevlendirmelerPersonelResponse
     */
    public $GetGorevlendirmePersonelResult;

    /**
     * Constructor method for GetGorevlendirmePersonelResponse.
     *
     * @uses GetGorevlendirmePersonelResponse::setGetGorevlendirmePersonelResult()
     *
     * @param \StructType\GorevlendirmelerPersonelResponse $getGorevlendirmePersonelResult
     */
    public function __construct(\StructType\GorevlendirmelerPersonelResponse $getGorevlendirmePersonelResult = null)
    {
        $this
            ->setGetGorevlendirmePersonelResult($getGorevlendirmePersonelResult);
    }

    /**
     * Get GetGorevlendirmePersonelResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GorevlendirmelerPersonelResponse|null
     */
    public function getGetGorevlendirmePersonelResult()
    {
        return isset($this->GetGorevlendirmePersonelResult) ? $this->GetGorevlendirmePersonelResult : null;
    }

    /**
     * Set GetGorevlendirmePersonelResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GorevlendirmelerPersonelResponse $getGorevlendirmePersonelResult
     *
     * @return \StructType\GetGorevlendirmePersonelResponse
     */
    public function setGetGorevlendirmePersonelResult(\StructType\GorevlendirmelerPersonelResponse $getGorevlendirmePersonelResult = null)
    {
        if (is_null($getGorevlendirmePersonelResult) || (is_array($getGorevlendirmePersonelResult) && empty($getGorevlendirmePersonelResult))) {
            unset($this->GetGorevlendirmePersonelResult);
        } else {
            $this->GetGorevlendirmePersonelResult = $getGorevlendirmePersonelResult;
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
     * @return \StructType\GetGorevlendirmePersonelResponse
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
