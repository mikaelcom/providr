<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetUstFakulteUstBirimResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GetUstFakulteUstBirimResponse.
 */
class GetUstFakulteUstBirimResponse extends ResponseBase
{
    /**
     * The ustBirimID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $ustBirimID;
    /**
     * The ustFakulteID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $ustFakulteID;
    /**
     * The GetUstFakulteUstBirimResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GetUstFakulteUstBirimResponse
     */
    public $GetUstFakulteUstBirimResult;

    /**
     * Constructor method for GetUstFakulteUstBirimResponse.
     *
     * @uses GetUstFakulteUstBirimResponse::setUstBirimID()
     * @uses GetUstFakulteUstBirimResponse::setUstFakulteID()
     * @uses GetUstFakulteUstBirimResponse::setGetUstFakulteUstBirimResult()
     *
     * @param int                                       $ustBirimID
     * @param int                                       $ustFakulteID
     * @param \StructType\GetUstFakulteUstBirimResponse $getUstFakulteUstBirimResult
     */
    public function __construct($ustBirimID = null, $ustFakulteID = null, \StructType\GetUstFakulteUstBirimResponse $getUstFakulteUstBirimResult = null)
    {
        $this
            ->setUstBirimID($ustBirimID)
            ->setUstFakulteID($ustFakulteID)
            ->setGetUstFakulteUstBirimResult($getUstFakulteUstBirimResult);
    }

    /**
     * Get ustBirimID value.
     *
     * @return int|null
     */
    public function getUstBirimID()
    {
        return $this->ustBirimID;
    }

    /**
     * Set ustBirimID value.
     *
     * @param int $ustBirimID
     *
     * @return \StructType\GetUstFakulteUstBirimResponse
     */
    public function setUstBirimID($ustBirimID = null)
    {
        // validation for constraint: int
        if (!is_null($ustBirimID) && !is_numeric($ustBirimID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($ustBirimID)), __LINE__);
        }
        $this->ustBirimID = $ustBirimID;

        return $this;
    }

    /**
     * Get ustFakulteID value.
     *
     * @return int|null
     */
    public function getUstFakulteID()
    {
        return $this->ustFakulteID;
    }

    /**
     * Set ustFakulteID value.
     *
     * @param int $ustFakulteID
     *
     * @return \StructType\GetUstFakulteUstBirimResponse
     */
    public function setUstFakulteID($ustFakulteID = null)
    {
        // validation for constraint: int
        if (!is_null($ustFakulteID) && !is_numeric($ustFakulteID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($ustFakulteID)), __LINE__);
        }
        $this->ustFakulteID = $ustFakulteID;

        return $this;
    }

    /**
     * Get GetUstFakulteUstBirimResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GetUstFakulteUstBirimResponse|null
     */
    public function getGetUstFakulteUstBirimResult()
    {
        return isset($this->GetUstFakulteUstBirimResult) ? $this->GetUstFakulteUstBirimResult : null;
    }

    /**
     * Set GetUstFakulteUstBirimResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GetUstFakulteUstBirimResponse $getUstFakulteUstBirimResult
     *
     * @return \StructType\GetUstFakulteUstBirimResponse
     */
    public function setGetUstFakulteUstBirimResult(\StructType\GetUstFakulteUstBirimResponse $getUstFakulteUstBirimResult = null)
    {
        if (is_null($getUstFakulteUstBirimResult) || (is_array($getUstFakulteUstBirimResult) && empty($getUstFakulteUstBirimResult))) {
            unset($this->GetUstFakulteUstBirimResult);
        } else {
            $this->GetUstFakulteUstBirimResult = $getUstFakulteUstBirimResult;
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
     * @return \StructType\GetUstFakulteUstBirimResponse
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
