<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for PoisAlongRouteResponseBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:PoisAlongRouteResponseBody.
 */
class PoisAlongRouteResponseBody extends AbstractStructBase
{
    /**
     * The POISearchMatches
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfPOIAlongRouteMatch
     */
    public $POISearchMatches;

    /**
     * Constructor method for PoisAlongRouteResponseBody.
     *
     * @uses PoisAlongRouteResponseBody::setPOISearchMatches()
     *
     * @param \ArrayType\ArrayOfPOIAlongRouteMatch $pOISearchMatches
     */
    public function __construct(\ArrayType\ArrayOfPOIAlongRouteMatch $pOISearchMatches = null)
    {
        $this
            ->setPOISearchMatches($pOISearchMatches);
    }

    /**
     * Get POISearchMatches value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfPOIAlongRouteMatch|null
     */
    public function getPOISearchMatches()
    {
        return isset($this->POISearchMatches) ? $this->POISearchMatches : null;
    }

    /**
     * Set POISearchMatches value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfPOIAlongRouteMatch $pOISearchMatches
     *
     * @return \StructType\PoisAlongRouteResponseBody
     */
    public function setPOISearchMatches(\ArrayType\ArrayOfPOIAlongRouteMatch $pOISearchMatches = null)
    {
        if (is_null($pOISearchMatches) || (is_array($pOISearchMatches) && empty($pOISearchMatches))) {
            unset($this->POISearchMatches);
        } else {
            $this->POISearchMatches = $pOISearchMatches;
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
     * @return \StructType\PoisAlongRouteResponseBody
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
