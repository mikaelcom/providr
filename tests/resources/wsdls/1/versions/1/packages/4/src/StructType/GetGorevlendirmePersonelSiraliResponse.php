<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetGorevlendirmePersonelSiraliResponse StructType.
 */
class GetGorevlendirmePersonelSiraliResponse extends AbstractStructBase
{
    /**
     * The GetGorevlendirmePersonelSiraliResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GorevlendirmelerPersonelResponse
     */
    public $GetGorevlendirmePersonelSiraliResult;

    /**
     * Constructor method for GetGorevlendirmePersonelSiraliResponse.
     *
     * @uses GetGorevlendirmePersonelSiraliResponse::setGetGorevlendirmePersonelSiraliResult()
     *
     * @param \StructType\GorevlendirmelerPersonelResponse $getGorevlendirmePersonelSiraliResult
     */
    public function __construct(\StructType\GorevlendirmelerPersonelResponse $getGorevlendirmePersonelSiraliResult = null)
    {
        $this
            ->setGetGorevlendirmePersonelSiraliResult($getGorevlendirmePersonelSiraliResult);
    }

    /**
     * Get GetGorevlendirmePersonelSiraliResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GorevlendirmelerPersonelResponse|null
     */
    public function getGetGorevlendirmePersonelSiraliResult()
    {
        return isset($this->GetGorevlendirmePersonelSiraliResult) ? $this->GetGorevlendirmePersonelSiraliResult : null;
    }

    /**
     * Set GetGorevlendirmePersonelSiraliResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GorevlendirmelerPersonelResponse $getGorevlendirmePersonelSiraliResult
     *
     * @return \StructType\GetGorevlendirmePersonelSiraliResponse
     */
    public function setGetGorevlendirmePersonelSiraliResult(\StructType\GorevlendirmelerPersonelResponse $getGorevlendirmePersonelSiraliResult = null)
    {
        if (is_null($getGorevlendirmePersonelSiraliResult) || (is_array($getGorevlendirmePersonelSiraliResult) && empty($getGorevlendirmePersonelSiraliResult))) {
            unset($this->GetGorevlendirmePersonelSiraliResult);
        } else {
            $this->GetGorevlendirmePersonelSiraliResult = $getGorevlendirmePersonelSiraliResult;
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
     * @return \StructType\GetGorevlendirmePersonelSiraliResponse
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
