<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetKurulKomisyonPersonelResponse StructType.
 */
class GetKurulKomisyonPersonelResponse extends AbstractStructBase
{
    /**
     * The GetKurulKomisyonPersonelResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KurulKomisyonPersonelResponse
     */
    public $GetKurulKomisyonPersonelResult;

    /**
     * Constructor method for GetKurulKomisyonPersonelResponse.
     *
     * @uses GetKurulKomisyonPersonelResponse::setGetKurulKomisyonPersonelResult()
     *
     * @param \StructType\KurulKomisyonPersonelResponse $getKurulKomisyonPersonelResult
     */
    public function __construct(\StructType\KurulKomisyonPersonelResponse $getKurulKomisyonPersonelResult = null)
    {
        $this
            ->setGetKurulKomisyonPersonelResult($getKurulKomisyonPersonelResult);
    }

    /**
     * Get GetKurulKomisyonPersonelResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KurulKomisyonPersonelResponse|null
     */
    public function getGetKurulKomisyonPersonelResult()
    {
        return isset($this->GetKurulKomisyonPersonelResult) ? $this->GetKurulKomisyonPersonelResult : null;
    }

    /**
     * Set GetKurulKomisyonPersonelResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\KurulKomisyonPersonelResponse $getKurulKomisyonPersonelResult
     *
     * @return \StructType\GetKurulKomisyonPersonelResponse
     */
    public function setGetKurulKomisyonPersonelResult(\StructType\KurulKomisyonPersonelResponse $getKurulKomisyonPersonelResult = null)
    {
        if (is_null($getKurulKomisyonPersonelResult) || (is_array($getKurulKomisyonPersonelResult) && empty($getKurulKomisyonPersonelResult))) {
            unset($this->GetKurulKomisyonPersonelResult);
        } else {
            $this->GetKurulKomisyonPersonelResult = $getKurulKomisyonPersonelResult;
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
     * @return \StructType\GetKurulKomisyonPersonelResponse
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
