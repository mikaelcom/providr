<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KrediKartiOdemeTransactionIsSuccessResponse StructType.
 */
class KrediKartiOdemeTransactionIsSuccessResponse extends AbstractStructBase
{
    /**
     * The KrediKartiOdemeTransactionIsSuccessResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KrediKartiOdemeTransactionResponse
     */
    public $KrediKartiOdemeTransactionIsSuccessResult;

    /**
     * Constructor method for KrediKartiOdemeTransactionIsSuccessResponse.
     *
     * @uses KrediKartiOdemeTransactionIsSuccessResponse::setKrediKartiOdemeTransactionIsSuccessResult()
     *
     * @param \StructType\KrediKartiOdemeTransactionResponse $krediKartiOdemeTransactionIsSuccessResult
     */
    public function __construct(\StructType\KrediKartiOdemeTransactionResponse $krediKartiOdemeTransactionIsSuccessResult = null)
    {
        $this
            ->setKrediKartiOdemeTransactionIsSuccessResult($krediKartiOdemeTransactionIsSuccessResult);
    }

    /**
     * Get KrediKartiOdemeTransactionIsSuccessResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KrediKartiOdemeTransactionResponse|null
     */
    public function getKrediKartiOdemeTransactionIsSuccessResult()
    {
        return isset($this->KrediKartiOdemeTransactionIsSuccessResult) ? $this->KrediKartiOdemeTransactionIsSuccessResult : null;
    }

    /**
     * Set KrediKartiOdemeTransactionIsSuccessResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\KrediKartiOdemeTransactionResponse $krediKartiOdemeTransactionIsSuccessResult
     *
     * @return \StructType\KrediKartiOdemeTransactionIsSuccessResponse
     */
    public function setKrediKartiOdemeTransactionIsSuccessResult(\StructType\KrediKartiOdemeTransactionResponse $krediKartiOdemeTransactionIsSuccessResult = null)
    {
        if (is_null($krediKartiOdemeTransactionIsSuccessResult) || (is_array($krediKartiOdemeTransactionIsSuccessResult) && empty($krediKartiOdemeTransactionIsSuccessResult))) {
            unset($this->KrediKartiOdemeTransactionIsSuccessResult);
        } else {
            $this->KrediKartiOdemeTransactionIsSuccessResult = $krediKartiOdemeTransactionIsSuccessResult;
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
     * @return \StructType\KrediKartiOdemeTransactionIsSuccessResponse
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
