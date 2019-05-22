<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DataFormatsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class DataFormatsType extends AbstractStructBase
{
    /**
     * The dataFormat
     * Meta informations extracted from the WSDL
     * - ref: bms:dataFormat.
     *
     * @var \Capture\StructType\DataFormatType
     */
    public $dataFormat;

    /**
     * Constructor method for DataFormatsType.
     *
     * @uses DataFormatsType::setDataFormat()
     *
     * @param \Capture\StructType\DataFormatType $dataFormat
     */
    public function __construct(\Capture\StructType\DataFormatType $dataFormat = null)
    {
        $this
            ->setDataFormat($dataFormat);
    }

    /**
     * Get dataFormat value.
     *
     * @return \Capture\StructType\DataFormatType|null
     */
    public function getDataFormat()
    {
        return $this->dataFormat;
    }

    /**
     * Set dataFormat value.
     *
     * @param \Capture\StructType\DataFormatType $dataFormat
     *
     * @return \Capture\StructType\DataFormatsType
     */
    public function setDataFormat(\Capture\StructType\DataFormatType $dataFormat = null)
    {
        $this->dataFormat = $dataFormat;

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
     * @return \Capture\StructType\DataFormatsType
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
