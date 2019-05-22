<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TenisKortuRezervasyonResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:TenisKortuRezervasyonResponse.
 */
class TenisKortuRezervasyonResponse extends AbstractStructBase
{
    /**
     * The haftaAcikMi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $haftaAcikMi;
    /**
     * The liste
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfTenisKortuRezervasyonListesiResponse
     */
    public $liste;

    /**
     * Constructor method for TenisKortuRezervasyonResponse.
     *
     * @uses TenisKortuRezervasyonResponse::setHaftaAcikMi()
     * @uses TenisKortuRezervasyonResponse::setListe()
     *
     * @param bool                                                   $haftaAcikMi
     * @param \ArrayType\ArrayOfTenisKortuRezervasyonListesiResponse $liste
     */
    public function __construct($haftaAcikMi = null, \ArrayType\ArrayOfTenisKortuRezervasyonListesiResponse $liste = null)
    {
        $this
            ->setHaftaAcikMi($haftaAcikMi)
            ->setListe($liste);
    }

    /**
     * Get haftaAcikMi value.
     *
     * @return bool|null
     */
    public function getHaftaAcikMi()
    {
        return $this->haftaAcikMi;
    }

    /**
     * Set haftaAcikMi value.
     *
     * @param bool $haftaAcikMi
     *
     * @return \StructType\TenisKortuRezervasyonResponse
     */
    public function setHaftaAcikMi($haftaAcikMi = null)
    {
        $this->haftaAcikMi = $haftaAcikMi;

        return $this;
    }

    /**
     * Get liste value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfTenisKortuRezervasyonListesiResponse|null
     */
    public function getListe()
    {
        return isset($this->liste) ? $this->liste : null;
    }

    /**
     * Set liste value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfTenisKortuRezervasyonListesiResponse $liste
     *
     * @return \StructType\TenisKortuRezervasyonResponse
     */
    public function setListe(\ArrayType\ArrayOfTenisKortuRezervasyonListesiResponse $liste = null)
    {
        if (is_null($liste) || (is_array($liste) && empty($liste))) {
            unset($this->liste);
        } else {
            $this->liste = $liste;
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
     * @return \StructType\TenisKortuRezervasyonResponse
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
