<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for IAS_PERSONEL_GOREVLERResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:IAS_PERSONEL_GOREVLERResponse.
 */
class IAS_PERSONEL_GOREVLERResponse extends AbstractStructBase
{
    /**
     * The PersonelDVO
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfIAS_PersonelGorevlerDVO
     */
    public $PersonelDVO;

    /**
     * Constructor method for IAS_PERSONEL_GOREVLERResponse.
     *
     * @uses IAS_PERSONEL_GOREVLERResponse::setPersonelDVO()
     *
     * @param \ArrayType\ArrayOfIAS_PersonelGorevlerDVO $personelDVO
     */
    public function __construct(\ArrayType\ArrayOfIAS_PersonelGorevlerDVO $personelDVO = null)
    {
        $this
            ->setPersonelDVO($personelDVO);
    }

    /**
     * Get PersonelDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfIAS_PersonelGorevlerDVO|null
     */
    public function getPersonelDVO()
    {
        return isset($this->PersonelDVO) ? $this->PersonelDVO : null;
    }

    /**
     * Set PersonelDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfIAS_PersonelGorevlerDVO $personelDVO
     *
     * @return \StructType\IAS_PERSONEL_GOREVLERResponse
     */
    public function setPersonelDVO(\ArrayType\ArrayOfIAS_PersonelGorevlerDVO $personelDVO = null)
    {
        if (is_null($personelDVO) || (is_array($personelDVO) && empty($personelDVO))) {
            unset($this->PersonelDVO);
        } else {
            $this->PersonelDVO = $personelDVO;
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
     * @return \StructType\IAS_PERSONEL_GOREVLERResponse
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
