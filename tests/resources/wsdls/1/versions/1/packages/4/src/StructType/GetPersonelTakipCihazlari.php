<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetPersonelTakipCihazlari StructType.
 */
class GetPersonelTakipCihazlari extends AbstractStructBase
{
    /**
     * The req
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\CihazlarRequest
     */
    public $req;

    /**
     * Constructor method for GetPersonelTakipCihazlari.
     *
     * @uses GetPersonelTakipCihazlari::setReq()
     *
     * @param \StructType\CihazlarRequest $req
     */
    public function __construct(\StructType\CihazlarRequest $req = null)
    {
        $this
            ->setReq($req);
    }

    /**
     * Get req value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\CihazlarRequest|null
     */
    public function getReq()
    {
        return isset($this->req) ? $this->req : null;
    }

    /**
     * Set req value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\CihazlarRequest $req
     *
     * @return \StructType\GetPersonelTakipCihazlari
     */
    public function setReq(\StructType\CihazlarRequest $req = null)
    {
        if (is_null($req) || (is_array($req) && empty($req))) {
            unset($this->req);
        } else {
            $this->req = $req;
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
     * @return \StructType\GetPersonelTakipCihazlari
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
