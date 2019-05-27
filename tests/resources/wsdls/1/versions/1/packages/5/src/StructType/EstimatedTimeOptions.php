<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for EstimatedTimeOptions StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:EstimatedTimeOptions.
 */
class EstimatedTimeOptions extends AbstractStructBase
{
    /**
     * The ETAETD
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $ETAETD;
    /**
     * The DateOption
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $DateOption;
    /**
     * The DateAndTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\DateTimeType
     */
    public $DateAndTime;

    /**
     * Constructor method for EstimatedTimeOptions.
     *
     * @uses EstimatedTimeOptions::setETAETD()
     * @uses EstimatedTimeOptions::setDateOption()
     * @uses EstimatedTimeOptions::setDateAndTime()
     *
     * @param string                   $eTAETD
     * @param string                   $dateOption
     * @param \StructType\DateTimeType $dateAndTime
     */
    public function __construct($eTAETD = null, $dateOption = null, \StructType\DateTimeType $dateAndTime = null)
    {
        $this
            ->setETAETD($eTAETD)
            ->setDateOption($dateOption)
            ->setDateAndTime($dateAndTime);
    }

    /**
     * Get ETAETD value.
     *
     * @return string|null
     */
    public function getETAETD()
    {
        return $this->ETAETD;
    }

    /**
     * Set ETAETD value.
     *
     * @uses \EnumType\ETAETDType::valueIsValid()
     * @uses \EnumType\ETAETDType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $eTAETD
     *
     * @return \StructType\EstimatedTimeOptions
     */
    public function setETAETD($eTAETD = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\ETAETDType::valueIsValid($eTAETD)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $eTAETD, implode(', ', \EnumType\ETAETDType::getValidValues())), __LINE__);
        }
        $this->ETAETD = $eTAETD;

        return $this;
    }

    /**
     * Get DateOption value.
     *
     * @return string|null
     */
    public function getDateOption()
    {
        return $this->DateOption;
    }

    /**
     * Set DateOption value.
     *
     * @uses \EnumType\DateOption::valueIsValid()
     * @uses \EnumType\DateOption::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $dateOption
     *
     * @return \StructType\EstimatedTimeOptions
     */
    public function setDateOption($dateOption = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\DateOption::valueIsValid($dateOption)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $dateOption, implode(', ', \EnumType\DateOption::getValidValues())), __LINE__);
        }
        $this->DateOption = $dateOption;

        return $this;
    }

    /**
     * Get DateAndTime value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\DateTimeType|null
     */
    public function getDateAndTime()
    {
        return isset($this->DateAndTime) ? $this->DateAndTime : null;
    }

    /**
     * Set DateAndTime value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\DateTimeType $dateAndTime
     *
     * @return \StructType\EstimatedTimeOptions
     */
    public function setDateAndTime(\StructType\DateTimeType $dateAndTime = null)
    {
        if (is_null($dateAndTime) || (is_array($dateAndTime) && empty($dateAndTime))) {
            unset($this->DateAndTime);
        } else {
            $this->DateAndTime = $dateAndTime;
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
     * @return \StructType\EstimatedTimeOptions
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
