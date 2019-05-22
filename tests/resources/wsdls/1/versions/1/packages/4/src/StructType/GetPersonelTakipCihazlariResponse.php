<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetPersonelTakipCihazlariResponse StructType.
 */
class GetPersonelTakipCihazlariResponse extends AbstractStructBase
{
    /**
     * The GetPersonelTakipCihazlariResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfCihazlarResponse
     */
    public $GetPersonelTakipCihazlariResult;

    /**
     * Constructor method for GetPersonelTakipCihazlariResponse.
     *
     * @uses GetPersonelTakipCihazlariResponse::setGetPersonelTakipCihazlariResult()
     *
     * @param \ArrayType\ArrayOfCihazlarResponse $getPersonelTakipCihazlariResult
     */
    public function __construct(\ArrayType\ArrayOfCihazlarResponse $getPersonelTakipCihazlariResult = null)
    {
        $this
            ->setGetPersonelTakipCihazlariResult($getPersonelTakipCihazlariResult);
    }

    /**
     * Get GetPersonelTakipCihazlariResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfCihazlarResponse|null
     */
    public function getGetPersonelTakipCihazlariResult()
    {
        return isset($this->GetPersonelTakipCihazlariResult) ? $this->GetPersonelTakipCihazlariResult : null;
    }

    /**
     * Set GetPersonelTakipCihazlariResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfCihazlarResponse $getPersonelTakipCihazlariResult
     *
     * @return \StructType\GetPersonelTakipCihazlariResponse
     */
    public function setGetPersonelTakipCihazlariResult(\ArrayType\ArrayOfCihazlarResponse $getPersonelTakipCihazlariResult = null)
    {
        if (is_null($getPersonelTakipCihazlariResult) || (is_array($getPersonelTakipCihazlariResult) && empty($getPersonelTakipCihazlariResult))) {
            unset($this->GetPersonelTakipCihazlariResult);
        } else {
            $this->GetPersonelTakipCihazlariResult = $getPersonelTakipCihazlariResult;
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
     * @return \StructType\GetPersonelTakipCihazlariResponse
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
