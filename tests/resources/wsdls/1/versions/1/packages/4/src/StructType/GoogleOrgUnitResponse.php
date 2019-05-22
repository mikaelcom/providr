<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GoogleOrgUnitResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GoogleOrgUnitResponse.
 */
class GoogleOrgUnitResponse extends ResponseBase
{
    /**
     * The Notification
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\NotificationResponse
     */
    public $Notification;
    /**
     * The OrgUnit
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\OrgUnit
     */
    public $OrgUnit;

    /**
     * Constructor method for GoogleOrgUnitResponse.
     *
     * @uses GoogleOrgUnitResponse::setNotification()
     * @uses GoogleOrgUnitResponse::setOrgUnit()
     *
     * @param \StructType\NotificationResponse $notification
     * @param \StructType\OrgUnit              $orgUnit
     */
    public function __construct(\StructType\NotificationResponse $notification = null, \StructType\OrgUnit $orgUnit = null)
    {
        $this
            ->setNotification($notification)
            ->setOrgUnit($orgUnit);
    }

    /**
     * Get Notification value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\NotificationResponse|null
     */
    public function getNotification()
    {
        return isset($this->Notification) ? $this->Notification : null;
    }

    /**
     * Set Notification value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\NotificationResponse $notification
     *
     * @return \StructType\GoogleOrgUnitResponse
     */
    public function setNotification(\StructType\NotificationResponse $notification = null)
    {
        if (is_null($notification) || (is_array($notification) && empty($notification))) {
            unset($this->Notification);
        } else {
            $this->Notification = $notification;
        }

        return $this;
    }

    /**
     * Get OrgUnit value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\OrgUnit|null
     */
    public function getOrgUnit()
    {
        return isset($this->OrgUnit) ? $this->OrgUnit : null;
    }

    /**
     * Set OrgUnit value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\OrgUnit $orgUnit
     *
     * @return \StructType\GoogleOrgUnitResponse
     */
    public function setOrgUnit(\StructType\OrgUnit $orgUnit = null)
    {
        if (is_null($orgUnit) || (is_array($orgUnit) && empty($orgUnit))) {
            unset($this->OrgUnit);
        } else {
            $this->OrgUnit = $orgUnit;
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
     * @return \StructType\GoogleOrgUnitResponse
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
