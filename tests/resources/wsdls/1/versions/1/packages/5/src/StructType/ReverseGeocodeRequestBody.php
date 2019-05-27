<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ReverseGeocodeRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ReverseGeocodeRequestBody.
 */
class ReverseGeocodeRequestBody extends AbstractStructBase
{
    /**
     * The Coords
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfReverseGeoCoord
     */
    public $Coords;
    /**
     * The IncludePostedSpeedLimit
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $IncludePostedSpeedLimit;
    /**
     * The MatchNamedRoadsOnly
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $MatchNamedRoadsOnly;
    /**
     * The MaxCleanupMiles
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var float
     */
    public $MaxCleanupMiles;

    /**
     * Constructor method for ReverseGeocodeRequestBody.
     *
     * @uses ReverseGeocodeRequestBody::setCoords()
     * @uses ReverseGeocodeRequestBody::setIncludePostedSpeedLimit()
     * @uses ReverseGeocodeRequestBody::setMatchNamedRoadsOnly()
     * @uses ReverseGeocodeRequestBody::setMaxCleanupMiles()
     *
     * @param \ArrayType\ArrayOfReverseGeoCoord $coords
     * @param bool                              $includePostedSpeedLimit
     * @param bool                              $matchNamedRoadsOnly
     * @param float                             $maxCleanupMiles
     */
    public function __construct(\ArrayType\ArrayOfReverseGeoCoord $coords = null, $includePostedSpeedLimit = null, $matchNamedRoadsOnly = null, $maxCleanupMiles = null)
    {
        $this
            ->setCoords($coords)
            ->setIncludePostedSpeedLimit($includePostedSpeedLimit)
            ->setMatchNamedRoadsOnly($matchNamedRoadsOnly)
            ->setMaxCleanupMiles($maxCleanupMiles);
    }

    /**
     * Get Coords value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfReverseGeoCoord|null
     */
    public function getCoords()
    {
        return isset($this->Coords) ? $this->Coords : null;
    }

    /**
     * Set Coords value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfReverseGeoCoord $coords
     *
     * @return \StructType\ReverseGeocodeRequestBody
     */
    public function setCoords(\ArrayType\ArrayOfReverseGeoCoord $coords = null)
    {
        if (is_null($coords) || (is_array($coords) && empty($coords))) {
            unset($this->Coords);
        } else {
            $this->Coords = $coords;
        }

        return $this;
    }

    /**
     * Get IncludePostedSpeedLimit value.
     *
     * @return bool|null
     */
    public function getIncludePostedSpeedLimit()
    {
        return $this->IncludePostedSpeedLimit;
    }

    /**
     * Set IncludePostedSpeedLimit value.
     *
     * @param bool $includePostedSpeedLimit
     *
     * @return \StructType\ReverseGeocodeRequestBody
     */
    public function setIncludePostedSpeedLimit($includePostedSpeedLimit = null)
    {
        $this->IncludePostedSpeedLimit = $includePostedSpeedLimit;

        return $this;
    }

    /**
     * Get MatchNamedRoadsOnly value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getMatchNamedRoadsOnly()
    {
        return isset($this->MatchNamedRoadsOnly) ? $this->MatchNamedRoadsOnly : null;
    }

    /**
     * Set MatchNamedRoadsOnly value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $matchNamedRoadsOnly
     *
     * @return \StructType\ReverseGeocodeRequestBody
     */
    public function setMatchNamedRoadsOnly($matchNamedRoadsOnly = null)
    {
        if (is_null($matchNamedRoadsOnly) || (is_array($matchNamedRoadsOnly) && empty($matchNamedRoadsOnly))) {
            unset($this->MatchNamedRoadsOnly);
        } else {
            $this->MatchNamedRoadsOnly = $matchNamedRoadsOnly;
        }

        return $this;
    }

    /**
     * Get MaxCleanupMiles value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return float|null
     */
    public function getMaxCleanupMiles()
    {
        return isset($this->MaxCleanupMiles) ? $this->MaxCleanupMiles : null;
    }

    /**
     * Set MaxCleanupMiles value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param float $maxCleanupMiles
     *
     * @return \StructType\ReverseGeocodeRequestBody
     */
    public function setMaxCleanupMiles($maxCleanupMiles = null)
    {
        if (is_null($maxCleanupMiles) || (is_array($maxCleanupMiles) && empty($maxCleanupMiles))) {
            unset($this->MaxCleanupMiles);
        } else {
            $this->MaxCleanupMiles = $maxCleanupMiles;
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
     * @return \StructType\ReverseGeocodeRequestBody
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
