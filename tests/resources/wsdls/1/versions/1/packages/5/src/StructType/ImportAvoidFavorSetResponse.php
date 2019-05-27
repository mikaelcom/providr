<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ImportAvoidFavorSetResponse StructType.
 */
class ImportAvoidFavorSetResponse extends AbstractStructBase
{
    /**
     * The ImportAvoidFavorSetResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\ImportAFSetResponse
     */
    public $ImportAvoidFavorSetResult;

    /**
     * Constructor method for ImportAvoidFavorSetResponse.
     *
     * @uses ImportAvoidFavorSetResponse::setImportAvoidFavorSetResult()
     *
     * @param \StructType\ImportAFSetResponse $importAvoidFavorSetResult
     */
    public function __construct(\StructType\ImportAFSetResponse $importAvoidFavorSetResult = null)
    {
        $this
            ->setImportAvoidFavorSetResult($importAvoidFavorSetResult);
    }

    /**
     * Get ImportAvoidFavorSetResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\ImportAFSetResponse|null
     */
    public function getImportAvoidFavorSetResult()
    {
        return isset($this->ImportAvoidFavorSetResult) ? $this->ImportAvoidFavorSetResult : null;
    }

    /**
     * Set ImportAvoidFavorSetResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\ImportAFSetResponse $importAvoidFavorSetResult
     *
     * @return \StructType\ImportAvoidFavorSetResponse
     */
    public function setImportAvoidFavorSetResult(\StructType\ImportAFSetResponse $importAvoidFavorSetResult = null)
    {
        if (is_null($importAvoidFavorSetResult) || (is_array($importAvoidFavorSetResult) && empty($importAvoidFavorSetResult))) {
            unset($this->ImportAvoidFavorSetResult);
        } else {
            $this->ImportAvoidFavorSetResult = $importAvoidFavorSetResult;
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
     * @return \StructType\ImportAvoidFavorSetResponse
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
