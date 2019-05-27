<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CaptureProfileType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Profile used by a capture media service to capture media content. The profile specifies how to make the capture, what media format(s) to output, and how it is processed.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class CaptureProfileType extends ProfileType
{
    /**
     * The transformAtom
     * Meta informations extracted from the WSDL
     * - documentation: Set of parameters that describe the output media format for the captured clip. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\TransformAtomType
     */
    public $transformAtom;
    /**
     * The transferAtom
     * Meta informations extracted from the WSDL
     * - documentation: Set of transfer parameters for the capture service, used to specify the target location for the output. | Mandatory | Mandatory
     * - maxOccurs: unbounded
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\TransferAtomType[]
     */
    public $transferAtom;
    /**
     * The outputFileNamePattern
     * Meta informations extracted from the WSDL
     * - documentation: Specifies a name for the file and, where applicable, a pattern for the names of the files to be output. | If the name is not provided, the service shall automatically generate a file name. The pattern should be specified using a
     * regular expression (IEEE POSIX Basic Regular Expressions (BRE) standard) to specify a pattern to build the output file name. The regular expression should allow to reference the following variables in the expression: - Profile name used for the
     * transformation; - Format name used for the transformation; - Frame number; - An index or counter which is incremented by 1 for each new file. | Required | Support or not for this parameter. When multiple output files are produced, include details of
     * the patterns. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $outputFileNamePattern;

    /**
     * Constructor method for CaptureProfileType.
     *
     * @uses CaptureProfileType::setTransformAtom()
     * @uses CaptureProfileType::setTransferAtom()
     * @uses CaptureProfileType::setOutputFileNamePattern()
     *
     * @param \Capture\StructType\TransformAtomType  $transformAtom
     * @param \Capture\StructType\TransferAtomType[] $transferAtom
     * @param string                                 $outputFileNamePattern
     */
    public function __construct(\Capture\StructType\TransformAtomType $transformAtom = null, array $transferAtom = [], $outputFileNamePattern = null)
    {
        $this
            ->setTransformAtom($transformAtom)
            ->setTransferAtom($transferAtom)
            ->setOutputFileNamePattern($outputFileNamePattern);
    }

    /**
     * Get transformAtom value.
     *
     * @return \Capture\StructType\TransformAtomType
     */
    public function getTransformAtom()
    {
        return $this->transformAtom;
    }

    /**
     * Set transformAtom value.
     *
     * @param \Capture\StructType\TransformAtomType $transformAtom
     *
     * @return \Capture\StructType\CaptureProfileType
     */
    public function setTransformAtom(\Capture\StructType\TransformAtomType $transformAtom = null)
    {
        $this->transformAtom = $transformAtom;

        return $this;
    }

    /**
     * Get transferAtom value.
     *
     * @return \Capture\StructType\TransferAtomType[]
     */
    public function getTransferAtom()
    {
        return $this->transferAtom;
    }

    /**
     * Set transferAtom value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TransferAtomType[] $transferAtom
     *
     * @return \Capture\StructType\CaptureProfileType
     */
    public function setTransferAtom(array $transferAtom = [])
    {
        foreach ($transferAtom as $captureProfileTypeTransferAtomItem) {
            // validation for constraint: itemType
            if (!$captureProfileTypeTransferAtomItem instanceof \Capture\StructType\TransferAtomType) {
                throw new \InvalidArgumentException(sprintf('The transferAtom property can only contain items of \Capture\StructType\TransferAtomType, "%s" given', is_object($captureProfileTypeTransferAtomItem) ? get_class($captureProfileTypeTransferAtomItem) : gettype($captureProfileTypeTransferAtomItem)), __LINE__);
            }
        }
        $this->transferAtom = $transferAtom;

        return $this;
    }

    /**
     * Add item to transferAtom value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TransferAtomType $item
     *
     * @return \Capture\StructType\CaptureProfileType
     */
    public function addToTransferAtom(\Capture\StructType\TransferAtomType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TransferAtomType) {
            throw new \InvalidArgumentException(sprintf('The transferAtom property can only contain items of \Capture\StructType\TransferAtomType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->transferAtom[] = $item;

        return $this;
    }

    /**
     * Get outputFileNamePattern value.
     *
     * @return string|null
     */
    public function getOutputFileNamePattern()
    {
        return $this->outputFileNamePattern;
    }

    /**
     * Set outputFileNamePattern value.
     *
     * @param string $outputFileNamePattern
     *
     * @return \Capture\StructType\CaptureProfileType
     */
    public function setOutputFileNamePattern($outputFileNamePattern = null)
    {
        // validation for constraint: string
        if (!is_null($outputFileNamePattern) && !is_string($outputFileNamePattern)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($outputFileNamePattern)), __LINE__);
        }
        $this->outputFileNamePattern = $outputFileNamePattern;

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
     * @return \Capture\StructType\CaptureProfileType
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
