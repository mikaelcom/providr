<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ImportAFSetResponseBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ImportAFSetResponseBody.
 */
class ImportAFSetResponseBody extends AbstractStructBase
{
    /**
     * The SetID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $SetID;

    /**
     * Constructor method for ImportAFSetResponseBody.
     *
     * @uses ImportAFSetResponseBody::setSetID()
     *
     * @param int $setID
     */
    public function __construct($setID = null)
    {
        $this
            ->setSetID($setID);
    }

    /**
     * Get SetID value.
     *
     * @return int|null
     */
    public function getSetID()
    {
        return $this->SetID;
    }

    /**
     * Set SetID value.
     *
     * @param int $setID
     *
     * @return \StructType\ImportAFSetResponseBody
     */
    public function setSetID($setID = null)
    {
        // validation for constraint: int
        if (!is_null($setID) && !is_numeric($setID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($setID)), __LINE__);
        }
        $this->SetID = $setID;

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
     * @return \StructType\ImportAFSetResponseBody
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
