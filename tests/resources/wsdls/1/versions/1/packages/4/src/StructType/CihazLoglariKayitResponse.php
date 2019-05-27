<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CihazLoglariKayitResponse StructType.
 */
class CihazLoglariKayitResponse extends AbstractStructBase
{
    /**
     * The CihazLoglariKayitResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfCihazLog
     */
    public $CihazLoglariKayitResult;

    /**
     * Constructor method for CihazLoglariKayitResponse.
     *
     * @uses CihazLoglariKayitResponse::setCihazLoglariKayitResult()
     *
     * @param \ArrayType\ArrayOfCihazLog $cihazLoglariKayitResult
     */
    public function __construct(\ArrayType\ArrayOfCihazLog $cihazLoglariKayitResult = null)
    {
        $this
            ->setCihazLoglariKayitResult($cihazLoglariKayitResult);
    }

    /**
     * Get CihazLoglariKayitResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfCihazLog|null
     */
    public function getCihazLoglariKayitResult()
    {
        return isset($this->CihazLoglariKayitResult) ? $this->CihazLoglariKayitResult : null;
    }

    /**
     * Set CihazLoglariKayitResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfCihazLog $cihazLoglariKayitResult
     *
     * @return \StructType\CihazLoglariKayitResponse
     */
    public function setCihazLoglariKayitResult(\ArrayType\ArrayOfCihazLog $cihazLoglariKayitResult = null)
    {
        if (is_null($cihazLoglariKayitResult) || (is_array($cihazLoglariKayitResult) && empty($cihazLoglariKayitResult))) {
            unset($this->CihazLoglariKayitResult);
        } else {
            $this->CihazLoglariKayitResult = $cihazLoglariKayitResult;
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
     * @return \StructType\CihazLoglariKayitResponse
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
