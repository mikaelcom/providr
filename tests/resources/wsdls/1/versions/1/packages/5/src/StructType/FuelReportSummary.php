<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for FuelReportSummary StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:FuelReportSummary.
 */
class FuelReportSummary extends AbstractStructBase
{
    /**
     * The OptFuel
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $OptFuel;
    /**
     * The TCost
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TCost;
    /**
     * The ACostG
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ACostG;
    /**
     * The ACostM
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ACostM;
    /**
     * The ECost
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ECost;
    /**
     * The ECostG
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ECostG;
    /**
     * The ECostM
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ECostM;
    /**
     * The TSave
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TSave;
    /**
     * The SaveG
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $SaveG;
    /**
     * The SaveM
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $SaveM;
    /**
     * The RtAvg
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $RtAvg;
    /**
     * The RtMax
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $RtMax;
    /**
     * The RtMin
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $RtMin;
    /**
     * The ReAvg
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ReAvg;
    /**
     * The ReMax
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ReMax;
    /**
     * The ReMin
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ReMin;

    /**
     * Constructor method for FuelReportSummary.
     *
     * @uses FuelReportSummary::setOptFuel()
     * @uses FuelReportSummary::setTCost()
     * @uses FuelReportSummary::setACostG()
     * @uses FuelReportSummary::setACostM()
     * @uses FuelReportSummary::setECost()
     * @uses FuelReportSummary::setECostG()
     * @uses FuelReportSummary::setECostM()
     * @uses FuelReportSummary::setTSave()
     * @uses FuelReportSummary::setSaveG()
     * @uses FuelReportSummary::setSaveM()
     * @uses FuelReportSummary::setRtAvg()
     * @uses FuelReportSummary::setRtMax()
     * @uses FuelReportSummary::setRtMin()
     * @uses FuelReportSummary::setReAvg()
     * @uses FuelReportSummary::setReMax()
     * @uses FuelReportSummary::setReMin()
     *
     * @param string $optFuel
     * @param string $tCost
     * @param string $aCostG
     * @param string $aCostM
     * @param string $eCost
     * @param string $eCostG
     * @param string $eCostM
     * @param string $tSave
     * @param string $saveG
     * @param string $saveM
     * @param string $rtAvg
     * @param string $rtMax
     * @param string $rtMin
     * @param string $reAvg
     * @param string $reMax
     * @param string $reMin
     */
    public function __construct($optFuel = null, $tCost = null, $aCostG = null, $aCostM = null, $eCost = null, $eCostG = null, $eCostM = null, $tSave = null, $saveG = null, $saveM = null, $rtAvg = null, $rtMax = null, $rtMin = null, $reAvg = null, $reMax = null, $reMin = null)
    {
        $this
            ->setOptFuel($optFuel)
            ->setTCost($tCost)
            ->setACostG($aCostG)
            ->setACostM($aCostM)
            ->setECost($eCost)
            ->setECostG($eCostG)
            ->setECostM($eCostM)
            ->setTSave($tSave)
            ->setSaveG($saveG)
            ->setSaveM($saveM)
            ->setRtAvg($rtAvg)
            ->setRtMax($rtMax)
            ->setRtMin($rtMin)
            ->setReAvg($reAvg)
            ->setReMax($reMax)
            ->setReMin($reMin);
    }

    /**
     * Get OptFuel value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getOptFuel()
    {
        return isset($this->OptFuel) ? $this->OptFuel : null;
    }

    /**
     * Set OptFuel value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $optFuel
     *
     * @return \StructType\FuelReportSummary
     */
    public function setOptFuel($optFuel = null)
    {
        // validation for constraint: string
        if (!is_null($optFuel) && !is_string($optFuel)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($optFuel)), __LINE__);
        }
        if (is_null($optFuel) || (is_array($optFuel) && empty($optFuel))) {
            unset($this->OptFuel);
        } else {
            $this->OptFuel = $optFuel;
        }

        return $this;
    }

    /**
     * Get TCost value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTCost()
    {
        return isset($this->TCost) ? $this->TCost : null;
    }

    /**
     * Set TCost value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tCost
     *
     * @return \StructType\FuelReportSummary
     */
    public function setTCost($tCost = null)
    {
        // validation for constraint: string
        if (!is_null($tCost) && !is_string($tCost)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tCost)), __LINE__);
        }
        if (is_null($tCost) || (is_array($tCost) && empty($tCost))) {
            unset($this->TCost);
        } else {
            $this->TCost = $tCost;
        }

        return $this;
    }

    /**
     * Get ACostG value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getACostG()
    {
        return isset($this->ACostG) ? $this->ACostG : null;
    }

    /**
     * Set ACostG value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $aCostG
     *
     * @return \StructType\FuelReportSummary
     */
    public function setACostG($aCostG = null)
    {
        // validation for constraint: string
        if (!is_null($aCostG) && !is_string($aCostG)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($aCostG)), __LINE__);
        }
        if (is_null($aCostG) || (is_array($aCostG) && empty($aCostG))) {
            unset($this->ACostG);
        } else {
            $this->ACostG = $aCostG;
        }

        return $this;
    }

    /**
     * Get ACostM value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getACostM()
    {
        return isset($this->ACostM) ? $this->ACostM : null;
    }

    /**
     * Set ACostM value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $aCostM
     *
     * @return \StructType\FuelReportSummary
     */
    public function setACostM($aCostM = null)
    {
        // validation for constraint: string
        if (!is_null($aCostM) && !is_string($aCostM)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($aCostM)), __LINE__);
        }
        if (is_null($aCostM) || (is_array($aCostM) && empty($aCostM))) {
            unset($this->ACostM);
        } else {
            $this->ACostM = $aCostM;
        }

        return $this;
    }

    /**
     * Get ECost value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getECost()
    {
        return isset($this->ECost) ? $this->ECost : null;
    }

    /**
     * Set ECost value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eCost
     *
     * @return \StructType\FuelReportSummary
     */
    public function setECost($eCost = null)
    {
        // validation for constraint: string
        if (!is_null($eCost) && !is_string($eCost)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eCost)), __LINE__);
        }
        if (is_null($eCost) || (is_array($eCost) && empty($eCost))) {
            unset($this->ECost);
        } else {
            $this->ECost = $eCost;
        }

        return $this;
    }

    /**
     * Get ECostG value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getECostG()
    {
        return isset($this->ECostG) ? $this->ECostG : null;
    }

    /**
     * Set ECostG value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eCostG
     *
     * @return \StructType\FuelReportSummary
     */
    public function setECostG($eCostG = null)
    {
        // validation for constraint: string
        if (!is_null($eCostG) && !is_string($eCostG)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eCostG)), __LINE__);
        }
        if (is_null($eCostG) || (is_array($eCostG) && empty($eCostG))) {
            unset($this->ECostG);
        } else {
            $this->ECostG = $eCostG;
        }

        return $this;
    }

    /**
     * Get ECostM value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getECostM()
    {
        return isset($this->ECostM) ? $this->ECostM : null;
    }

    /**
     * Set ECostM value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eCostM
     *
     * @return \StructType\FuelReportSummary
     */
    public function setECostM($eCostM = null)
    {
        // validation for constraint: string
        if (!is_null($eCostM) && !is_string($eCostM)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eCostM)), __LINE__);
        }
        if (is_null($eCostM) || (is_array($eCostM) && empty($eCostM))) {
            unset($this->ECostM);
        } else {
            $this->ECostM = $eCostM;
        }

        return $this;
    }

    /**
     * Get TSave value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTSave()
    {
        return isset($this->TSave) ? $this->TSave : null;
    }

    /**
     * Set TSave value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tSave
     *
     * @return \StructType\FuelReportSummary
     */
    public function setTSave($tSave = null)
    {
        // validation for constraint: string
        if (!is_null($tSave) && !is_string($tSave)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tSave)), __LINE__);
        }
        if (is_null($tSave) || (is_array($tSave) && empty($tSave))) {
            unset($this->TSave);
        } else {
            $this->TSave = $tSave;
        }

        return $this;
    }

    /**
     * Get SaveG value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSaveG()
    {
        return isset($this->SaveG) ? $this->SaveG : null;
    }

    /**
     * Set SaveG value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $saveG
     *
     * @return \StructType\FuelReportSummary
     */
    public function setSaveG($saveG = null)
    {
        // validation for constraint: string
        if (!is_null($saveG) && !is_string($saveG)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($saveG)), __LINE__);
        }
        if (is_null($saveG) || (is_array($saveG) && empty($saveG))) {
            unset($this->SaveG);
        } else {
            $this->SaveG = $saveG;
        }

        return $this;
    }

    /**
     * Get SaveM value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSaveM()
    {
        return isset($this->SaveM) ? $this->SaveM : null;
    }

    /**
     * Set SaveM value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $saveM
     *
     * @return \StructType\FuelReportSummary
     */
    public function setSaveM($saveM = null)
    {
        // validation for constraint: string
        if (!is_null($saveM) && !is_string($saveM)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($saveM)), __LINE__);
        }
        if (is_null($saveM) || (is_array($saveM) && empty($saveM))) {
            unset($this->SaveM);
        } else {
            $this->SaveM = $saveM;
        }

        return $this;
    }

    /**
     * Get RtAvg value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getRtAvg()
    {
        return isset($this->RtAvg) ? $this->RtAvg : null;
    }

    /**
     * Set RtAvg value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $rtAvg
     *
     * @return \StructType\FuelReportSummary
     */
    public function setRtAvg($rtAvg = null)
    {
        // validation for constraint: string
        if (!is_null($rtAvg) && !is_string($rtAvg)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($rtAvg)), __LINE__);
        }
        if (is_null($rtAvg) || (is_array($rtAvg) && empty($rtAvg))) {
            unset($this->RtAvg);
        } else {
            $this->RtAvg = $rtAvg;
        }

        return $this;
    }

    /**
     * Get RtMax value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getRtMax()
    {
        return isset($this->RtMax) ? $this->RtMax : null;
    }

    /**
     * Set RtMax value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $rtMax
     *
     * @return \StructType\FuelReportSummary
     */
    public function setRtMax($rtMax = null)
    {
        // validation for constraint: string
        if (!is_null($rtMax) && !is_string($rtMax)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($rtMax)), __LINE__);
        }
        if (is_null($rtMax) || (is_array($rtMax) && empty($rtMax))) {
            unset($this->RtMax);
        } else {
            $this->RtMax = $rtMax;
        }

        return $this;
    }

    /**
     * Get RtMin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getRtMin()
    {
        return isset($this->RtMin) ? $this->RtMin : null;
    }

    /**
     * Set RtMin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $rtMin
     *
     * @return \StructType\FuelReportSummary
     */
    public function setRtMin($rtMin = null)
    {
        // validation for constraint: string
        if (!is_null($rtMin) && !is_string($rtMin)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($rtMin)), __LINE__);
        }
        if (is_null($rtMin) || (is_array($rtMin) && empty($rtMin))) {
            unset($this->RtMin);
        } else {
            $this->RtMin = $rtMin;
        }

        return $this;
    }

    /**
     * Get ReAvg value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getReAvg()
    {
        return isset($this->ReAvg) ? $this->ReAvg : null;
    }

    /**
     * Set ReAvg value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $reAvg
     *
     * @return \StructType\FuelReportSummary
     */
    public function setReAvg($reAvg = null)
    {
        // validation for constraint: string
        if (!is_null($reAvg) && !is_string($reAvg)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($reAvg)), __LINE__);
        }
        if (is_null($reAvg) || (is_array($reAvg) && empty($reAvg))) {
            unset($this->ReAvg);
        } else {
            $this->ReAvg = $reAvg;
        }

        return $this;
    }

    /**
     * Get ReMax value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getReMax()
    {
        return isset($this->ReMax) ? $this->ReMax : null;
    }

    /**
     * Set ReMax value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $reMax
     *
     * @return \StructType\FuelReportSummary
     */
    public function setReMax($reMax = null)
    {
        // validation for constraint: string
        if (!is_null($reMax) && !is_string($reMax)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($reMax)), __LINE__);
        }
        if (is_null($reMax) || (is_array($reMax) && empty($reMax))) {
            unset($this->ReMax);
        } else {
            $this->ReMax = $reMax;
        }

        return $this;
    }

    /**
     * Get ReMin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getReMin()
    {
        return isset($this->ReMin) ? $this->ReMin : null;
    }

    /**
     * Set ReMin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $reMin
     *
     * @return \StructType\FuelReportSummary
     */
    public function setReMin($reMin = null)
    {
        // validation for constraint: string
        if (!is_null($reMin) && !is_string($reMin)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($reMin)), __LINE__);
        }
        if (is_null($reMin) || (is_array($reMin) && empty($reMin))) {
            unset($this->ReMin);
        } else {
            $this->ReMin = $reMin;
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
     * @return \StructType\FuelReportSummary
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
