<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StopCosts StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:StopCosts.
 */
class StopCosts extends AbstractStructBase
{
    /**
     * The CostOfStop
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var float
     */
    public $CostOfStop;
    /**
     * The HoursPerStop
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var float
     */
    public $HoursPerStop;
    /**
     * The Loaded
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $Loaded;
    /**
     * The OnDuty
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $OnDuty;
    /**
     * The UseOrigin
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $UseOrigin;

    /**
     * Constructor method for StopCosts.
     *
     * @uses StopCosts::setCostOfStop()
     * @uses StopCosts::setHoursPerStop()
     * @uses StopCosts::setLoaded()
     * @uses StopCosts::setOnDuty()
     * @uses StopCosts::setUseOrigin()
     *
     * @param float $costOfStop
     * @param float $hoursPerStop
     * @param bool  $loaded
     * @param bool  $onDuty
     * @param bool  $useOrigin
     */
    public function __construct($costOfStop = null, $hoursPerStop = null, $loaded = null, $onDuty = null, $useOrigin = null)
    {
        $this
            ->setCostOfStop($costOfStop)
            ->setHoursPerStop($hoursPerStop)
            ->setLoaded($loaded)
            ->setOnDuty($onDuty)
            ->setUseOrigin($useOrigin);
    }

    /**
     * Get CostOfStop value.
     *
     * @return float|null
     */
    public function getCostOfStop()
    {
        return $this->CostOfStop;
    }

    /**
     * Set CostOfStop value.
     *
     * @param float $costOfStop
     *
     * @return \StructType\StopCosts
     */
    public function setCostOfStop($costOfStop = null)
    {
        $this->CostOfStop = $costOfStop;

        return $this;
    }

    /**
     * Get HoursPerStop value.
     *
     * @return float|null
     */
    public function getHoursPerStop()
    {
        return $this->HoursPerStop;
    }

    /**
     * Set HoursPerStop value.
     *
     * @param float $hoursPerStop
     *
     * @return \StructType\StopCosts
     */
    public function setHoursPerStop($hoursPerStop = null)
    {
        $this->HoursPerStop = $hoursPerStop;

        return $this;
    }

    /**
     * Get Loaded value.
     *
     * @return bool|null
     */
    public function getLoaded()
    {
        return $this->Loaded;
    }

    /**
     * Set Loaded value.
     *
     * @param bool $loaded
     *
     * @return \StructType\StopCosts
     */
    public function setLoaded($loaded = null)
    {
        $this->Loaded = $loaded;

        return $this;
    }

    /**
     * Get OnDuty value.
     *
     * @return bool|null
     */
    public function getOnDuty()
    {
        return $this->OnDuty;
    }

    /**
     * Set OnDuty value.
     *
     * @param bool $onDuty
     *
     * @return \StructType\StopCosts
     */
    public function setOnDuty($onDuty = null)
    {
        $this->OnDuty = $onDuty;

        return $this;
    }

    /**
     * Get UseOrigin value.
     *
     * @return bool|null
     */
    public function getUseOrigin()
    {
        return $this->UseOrigin;
    }

    /**
     * Set UseOrigin value.
     *
     * @param bool $useOrigin
     *
     * @return \StructType\StopCosts
     */
    public function setUseOrigin($useOrigin = null)
    {
        $this->UseOrigin = $useOrigin;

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
     * @return \StructType\StopCosts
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
