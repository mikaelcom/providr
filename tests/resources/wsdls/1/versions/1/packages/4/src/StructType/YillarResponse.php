<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for YillarResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:YillarResponse.
 */
class YillarResponse extends AbstractStructBase
{
    /**
     * The ID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $ID;
    /**
     * The aktifDonemID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $aktifDonemID;
    /**
     * The alive
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $alive;
    /**
     * The devamsizlikSaati
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $devamsizlikSaati;
    /**
     * The guid
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true
     * - pattern: [\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}
     * - type: tns:guid.
     *
     * @var string
     */
    public $guid;
    /**
     * The status
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $status;
    /**
     * The yil1
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $yil1;
    /**
     * The yil2
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $yil2;
    /**
     * The yilAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $yilAdi;

    /**
     * Constructor method for YillarResponse.
     *
     * @uses YillarResponse::setID()
     * @uses YillarResponse::setAktifDonemID()
     * @uses YillarResponse::setAlive()
     * @uses YillarResponse::setDevamsizlikSaati()
     * @uses YillarResponse::setGuid()
     * @uses YillarResponse::setStatus()
     * @uses YillarResponse::setYil1()
     * @uses YillarResponse::setYil2()
     * @uses YillarResponse::setYilAdi()
     *
     * @param int    $iD
     * @param int    $aktifDonemID
     * @param bool   $alive
     * @param int    $devamsizlikSaati
     * @param string $guid
     * @param bool   $status
     * @param int    $yil1
     * @param int    $yil2
     * @param string $yilAdi
     */
    public function __construct($iD = null, $aktifDonemID = null, $alive = null, $devamsizlikSaati = null, $guid = null, $status = null, $yil1 = null, $yil2 = null, $yilAdi = null)
    {
        $this
            ->setID($iD)
            ->setAktifDonemID($aktifDonemID)
            ->setAlive($alive)
            ->setDevamsizlikSaati($devamsizlikSaati)
            ->setGuid($guid)
            ->setStatus($status)
            ->setYil1($yil1)
            ->setYil2($yil2)
            ->setYilAdi($yilAdi);
    }

    /**
     * Get ID value.
     *
     * @return int|null
     */
    public function getID()
    {
        return $this->ID;
    }

    /**
     * Set ID value.
     *
     * @param int $iD
     *
     * @return \StructType\YillarResponse
     */
    public function setID($iD = null)
    {
        // validation for constraint: int
        if (!is_null($iD) && !is_numeric($iD)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($iD)), __LINE__);
        }
        $this->ID = $iD;

        return $this;
    }

    /**
     * Get aktifDonemID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getAktifDonemID()
    {
        return isset($this->aktifDonemID) ? $this->aktifDonemID : null;
    }

    /**
     * Set aktifDonemID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $aktifDonemID
     *
     * @return \StructType\YillarResponse
     */
    public function setAktifDonemID($aktifDonemID = null)
    {
        // validation for constraint: int
        if (!is_null($aktifDonemID) && !is_numeric($aktifDonemID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($aktifDonemID)), __LINE__);
        }
        if (is_null($aktifDonemID) || (is_array($aktifDonemID) && empty($aktifDonemID))) {
            unset($this->aktifDonemID);
        } else {
            $this->aktifDonemID = $aktifDonemID;
        }

        return $this;
    }

    /**
     * Get alive value.
     *
     * @return bool|null
     */
    public function getAlive()
    {
        return $this->alive;
    }

    /**
     * Set alive value.
     *
     * @param bool $alive
     *
     * @return \StructType\YillarResponse
     */
    public function setAlive($alive = null)
    {
        $this->alive = $alive;

        return $this;
    }

    /**
     * Get devamsizlikSaati value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getDevamsizlikSaati()
    {
        return isset($this->devamsizlikSaati) ? $this->devamsizlikSaati : null;
    }

    /**
     * Set devamsizlikSaati value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $devamsizlikSaati
     *
     * @return \StructType\YillarResponse
     */
    public function setDevamsizlikSaati($devamsizlikSaati = null)
    {
        // validation for constraint: int
        if (!is_null($devamsizlikSaati) && !is_numeric($devamsizlikSaati)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($devamsizlikSaati)), __LINE__);
        }
        if (is_null($devamsizlikSaati) || (is_array($devamsizlikSaati) && empty($devamsizlikSaati))) {
            unset($this->devamsizlikSaati);
        } else {
            $this->devamsizlikSaati = $devamsizlikSaati;
        }

        return $this;
    }

    /**
     * Get guid value.
     *
     * @return string|null
     */
    public function getGuid()
    {
        return $this->guid;
    }

    /**
     * Set guid value.
     *
     * @param string $guid
     *
     * @return \StructType\YillarResponse
     */
    public function setGuid($guid = null)
    {
        // validation for constraint: pattern
        if (is_scalar($guid) && !preg_match('/[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}/', $guid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a scalar value that matches "[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}", "%s" given', var_export($guid, true)), __LINE__);
        }
        // validation for constraint: string
        if (!is_null($guid) && !is_string($guid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($guid)), __LINE__);
        }
        $this->guid = $guid;

        return $this;
    }

    /**
     * Get status value.
     *
     * @return bool|null
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Set status value.
     *
     * @param bool $status
     *
     * @return \StructType\YillarResponse
     */
    public function setStatus($status = null)
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get yil1 value.
     *
     * @return int|null
     */
    public function getYil1()
    {
        return $this->yil1;
    }

    /**
     * Set yil1 value.
     *
     * @param int $yil1
     *
     * @return \StructType\YillarResponse
     */
    public function setYil1($yil1 = null)
    {
        // validation for constraint: int
        if (!is_null($yil1) && !is_numeric($yil1)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($yil1)), __LINE__);
        }
        $this->yil1 = $yil1;

        return $this;
    }

    /**
     * Get yil2 value.
     *
     * @return int|null
     */
    public function getYil2()
    {
        return $this->yil2;
    }

    /**
     * Set yil2 value.
     *
     * @param int $yil2
     *
     * @return \StructType\YillarResponse
     */
    public function setYil2($yil2 = null)
    {
        // validation for constraint: int
        if (!is_null($yil2) && !is_numeric($yil2)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($yil2)), __LINE__);
        }
        $this->yil2 = $yil2;

        return $this;
    }

    /**
     * Get yilAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getYilAdi()
    {
        return isset($this->yilAdi) ? $this->yilAdi : null;
    }

    /**
     * Set yilAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $yilAdi
     *
     * @return \StructType\YillarResponse
     */
    public function setYilAdi($yilAdi = null)
    {
        // validation for constraint: string
        if (!is_null($yilAdi) && !is_string($yilAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($yilAdi)), __LINE__);
        }
        if (is_null($yilAdi) || (is_array($yilAdi) && empty($yilAdi))) {
            unset($this->yilAdi);
        } else {
            $this->yilAdi = $yilAdi;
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
     * @return \StructType\YillarResponse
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
