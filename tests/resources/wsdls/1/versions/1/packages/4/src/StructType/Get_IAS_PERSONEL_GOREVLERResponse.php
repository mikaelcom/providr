<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for Get_IAS_PERSONEL_GOREVLERResponse StructType.
 */
class Get_IAS_PERSONEL_GOREVLERResponse extends AbstractStructBase
{
    /**
     * The Get_IAS_PERSONEL_GOREVLERResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\IAS_PERSONEL_GOREVLERResponse
     */
    public $Get_IAS_PERSONEL_GOREVLERResult;

    /**
     * Constructor method for Get_IAS_PERSONEL_GOREVLERResponse.
     *
     * @uses Get_IAS_PERSONEL_GOREVLERResponse::setGet_IAS_PERSONEL_GOREVLERResult()
     *
     * @param \StructType\IAS_PERSONEL_GOREVLERResponse $get_IAS_PERSONEL_GOREVLERResult
     */
    public function __construct(\StructType\IAS_PERSONEL_GOREVLERResponse $get_IAS_PERSONEL_GOREVLERResult = null)
    {
        $this
            ->setGet_IAS_PERSONEL_GOREVLERResult($get_IAS_PERSONEL_GOREVLERResult);
    }

    /**
     * Get Get_IAS_PERSONEL_GOREVLERResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\IAS_PERSONEL_GOREVLERResponse|null
     */
    public function getGet_IAS_PERSONEL_GOREVLERResult()
    {
        return isset($this->Get_IAS_PERSONEL_GOREVLERResult) ? $this->Get_IAS_PERSONEL_GOREVLERResult : null;
    }

    /**
     * Set Get_IAS_PERSONEL_GOREVLERResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\IAS_PERSONEL_GOREVLERResponse $get_IAS_PERSONEL_GOREVLERResult
     *
     * @return \StructType\Get_IAS_PERSONEL_GOREVLERResponse
     */
    public function setGet_IAS_PERSONEL_GOREVLERResult(\StructType\IAS_PERSONEL_GOREVLERResponse $get_IAS_PERSONEL_GOREVLERResult = null)
    {
        if (is_null($get_IAS_PERSONEL_GOREVLERResult) || (is_array($get_IAS_PERSONEL_GOREVLERResult) && empty($get_IAS_PERSONEL_GOREVLERResult))) {
            unset($this->Get_IAS_PERSONEL_GOREVLERResult);
        } else {
            $this->Get_IAS_PERSONEL_GOREVLERResult = $get_IAS_PERSONEL_GOREVLERResult;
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
     * @return \StructType\Get_IAS_PERSONEL_GOREVLERResponse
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
