<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ContainerFormatsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ContainerFormatsType extends AbstractStructBase
{
    /**
     * The containerFormat
     * Meta informations extracted from the WSDL
     * - ref: bms:containerFormat.
     *
     * @var \Capture\StructType\ContainerFormatType
     */
    public $containerFormat;

    /**
     * Constructor method for ContainerFormatsType.
     *
     * @uses ContainerFormatsType::setContainerFormat()
     *
     * @param \Capture\StructType\ContainerFormatType $containerFormat
     */
    public function __construct(\Capture\StructType\ContainerFormatType $containerFormat = null)
    {
        $this
            ->setContainerFormat($containerFormat);
    }

    /**
     * Get containerFormat value.
     *
     * @return \Capture\StructType\ContainerFormatType|null
     */
    public function getContainerFormat()
    {
        return $this->containerFormat;
    }

    /**
     * Set containerFormat value.
     *
     * @param \Capture\StructType\ContainerFormatType $containerFormat
     *
     * @return \Capture\StructType\ContainerFormatsType
     */
    public function setContainerFormat(\Capture\StructType\ContainerFormatType $containerFormat = null)
    {
        $this->containerFormat = $containerFormat;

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
     * @return \Capture\StructType\ContainerFormatsType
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
