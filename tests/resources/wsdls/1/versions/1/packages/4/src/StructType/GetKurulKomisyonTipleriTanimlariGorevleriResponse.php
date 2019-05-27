<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetKurulKomisyonTipleriTanimlariGorevleriResponse
 * StructType.
 */
class GetKurulKomisyonTipleriTanimlariGorevleriResponse extends AbstractStructBase
{
    /**
     * The GetKurulKomisyonTipleriTanimlariGorevleriResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KurulKomisyonTipleriTanimlariGorevleriResponse
     */
    public $GetKurulKomisyonTipleriTanimlariGorevleriResult;

    /**
     * Constructor method for GetKurulKomisyonTipleriTanimlariGorevleriResponse.
     *
     * @uses GetKurulKomisyonTipleriTanimlariGorevleriResponse::setGetKurulKomisyonTipleriTanimlariGorevleriResult()
     *
     * @param \StructType\KurulKomisyonTipleriTanimlariGorevleriResponse $getKurulKomisyonTipleriTanimlariGorevleriResult
     */
    public function __construct(\StructType\KurulKomisyonTipleriTanimlariGorevleriResponse $getKurulKomisyonTipleriTanimlariGorevleriResult = null)
    {
        $this
            ->setGetKurulKomisyonTipleriTanimlariGorevleriResult($getKurulKomisyonTipleriTanimlariGorevleriResult);
    }

    /**
     * Get GetKurulKomisyonTipleriTanimlariGorevleriResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KurulKomisyonTipleriTanimlariGorevleriResponse|null
     */
    public function getGetKurulKomisyonTipleriTanimlariGorevleriResult()
    {
        return isset($this->GetKurulKomisyonTipleriTanimlariGorevleriResult) ? $this->GetKurulKomisyonTipleriTanimlariGorevleriResult : null;
    }

    /**
     * Set GetKurulKomisyonTipleriTanimlariGorevleriResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\KurulKomisyonTipleriTanimlariGorevleriResponse $getKurulKomisyonTipleriTanimlariGorevleriResult
     *
     * @return \StructType\GetKurulKomisyonTipleriTanimlariGorevleriResponse
     */
    public function setGetKurulKomisyonTipleriTanimlariGorevleriResult(\StructType\KurulKomisyonTipleriTanimlariGorevleriResponse $getKurulKomisyonTipleriTanimlariGorevleriResult = null)
    {
        if (is_null($getKurulKomisyonTipleriTanimlariGorevleriResult) || (is_array($getKurulKomisyonTipleriTanimlariGorevleriResult) && empty($getKurulKomisyonTipleriTanimlariGorevleriResult))) {
            unset($this->GetKurulKomisyonTipleriTanimlariGorevleriResult);
        } else {
            $this->GetKurulKomisyonTipleriTanimlariGorevleriResult = $getKurulKomisyonTipleriTanimlariGorevleriResult;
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
     * @return \StructType\GetKurulKomisyonTipleriTanimlariGorevleriResponse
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
