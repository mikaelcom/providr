<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ContainerFormatType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Container/wrapper format that is used in complement to the streams encoding, for example MXF, wave, Quicktime, etc.. See 'fileFormat' in EBU Tech 3293 for more information.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ContainerFormatType extends FormatType
{
    /**
     * The containerFormat
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ContainerFormat
     */
    public $containerFormat;

    /**
     * Constructor method for ContainerFormatType.
     *
     * @uses ContainerFormatType::setContainerFormat()
     *
     * @param \Capture\StructType\ContainerFormat $containerFormat
     */
    public function __construct(\Capture\StructType\ContainerFormat $containerFormat = null)
    {
        $this
            ->setContainerFormat($containerFormat);
    }

    /**
     * Get containerFormat value.
     *
     * @return \Capture\StructType\ContainerFormat|null
     */
    public function getContainerFormat()
    {
        return $this->containerFormat;
    }

    /**
     * Set containerFormat value.
     *
     * @param \Capture\StructType\ContainerFormat $containerFormat
     *
     * @return \Capture\StructType\ContainerFormatType
     */
    public function setContainerFormat(\Capture\StructType\ContainerFormat $containerFormat = null)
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
     * @return \Capture\StructType\ContainerFormatType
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
