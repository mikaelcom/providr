<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AddPersonOrgUnitsResponse StructType.
 */
class AddPersonOrgUnitsResponse extends AbstractStructBase
{
    /**
     * The AddPersonOrgUnitsResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\NotificationResponse
     */
    public $AddPersonOrgUnitsResult;

    /**
     * Constructor method for AddPersonOrgUnitsResponse.
     *
     * @uses AddPersonOrgUnitsResponse::setAddPersonOrgUnitsResult()
     *
     * @param \StructType\NotificationResponse $addPersonOrgUnitsResult
     */
    public function __construct(\StructType\NotificationResponse $addPersonOrgUnitsResult = null)
    {
        $this
            ->setAddPersonOrgUnitsResult($addPersonOrgUnitsResult);
    }

    /**
     * Get AddPersonOrgUnitsResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\NotificationResponse|null
     */
    public function getAddPersonOrgUnitsResult()
    {
        return isset($this->AddPersonOrgUnitsResult) ? $this->AddPersonOrgUnitsResult : null;
    }

    /**
     * Set AddPersonOrgUnitsResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\NotificationResponse $addPersonOrgUnitsResult
     *
     * @return \StructType\AddPersonOrgUnitsResponse
     */
    public function setAddPersonOrgUnitsResult(\StructType\NotificationResponse $addPersonOrgUnitsResult = null)
    {
        if (is_null($addPersonOrgUnitsResult) || (is_array($addPersonOrgUnitsResult) && empty($addPersonOrgUnitsResult))) {
            unset($this->AddPersonOrgUnitsResult);
        } else {
            $this->AddPersonOrgUnitsResult = $addPersonOrgUnitsResult;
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
     * @return \StructType\AddPersonOrgUnitsResponse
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
