<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TransferAtomType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Parameters specific to transfer media services that can be re-used for other services. Note: Some parameters might be added to the atom in future version to specify network resource utilization, a list of acceptable transfer
 * mechanisms or additional security options including whether the received files should be checked against a fingerprint and whether they are encrypted.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class TransferAtomType extends AbstractStructBase
{
    /**
     * The destination
     * Meta informations extracted from the WSDL
     * - documentation: Destination path for the target. | The URL field shall follow the standard structure for a URL as defined in RFC1738 - Uniform Resource Locators (URL). In case of a file protocol scheme, the host field shall explicitly be included in
     * the URL. The URL covers different protocol schemes, such as NFS mounts RFC2224, which defines nfs://[host]:[port]/[directory].../[filename], and the internet draft for the smb: scheme for CIFS, with the restriction that only the path and not the file
     * name shall be provided. | Required | Kinds of destination supported. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $destination;
    /**
     * The ExtensionGroup
     * Meta informations extracted from the WSDL
     * - documentation: Extension point.
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionGroup
     */
    public $ExtensionGroup;
    /**
     * The ExtensionAttributes
     * Meta informations extracted from the WSDL
     * - documentation: Extension point.
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionAttributes
     */
    public $ExtensionAttributes;

    /**
     * Constructor method for TransferAtomType.
     *
     * @uses TransferAtomType::setDestination()
     * @uses TransferAtomType::setExtensionGroup()
     * @uses TransferAtomType::setExtensionAttributes()
     *
     * @param string                                  $destination
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     */
    public function __construct($destination = null, \Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this
            ->setDestination($destination)
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get destination value.
     *
     * @return string
     */
    public function getDestination()
    {
        return $this->destination;
    }

    /**
     * Set destination value.
     *
     * @param string $destination
     *
     * @return \Capture\StructType\TransferAtomType
     */
    public function setDestination($destination = null)
    {
        // validation for constraint: string
        if (!is_null($destination) && !is_string($destination)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($destination)), __LINE__);
        }
        $this->destination = $destination;

        return $this;
    }

    /**
     * Get ExtensionGroup value.
     *
     * @return \Capture\StructType\ExtensionGroup|null
     */
    public function getExtensionGroup()
    {
        return $this->ExtensionGroup;
    }

    /**
     * Set ExtensionGroup value.
     *
     * @param \Capture\StructType\ExtensionGroup $extensionGroup
     *
     * @return \Capture\StructType\TransferAtomType
     */
    public function setExtensionGroup(\Capture\StructType\ExtensionGroup $extensionGroup = null)
    {
        $this->ExtensionGroup = $extensionGroup;

        return $this;
    }

    /**
     * Get ExtensionAttributes value.
     *
     * @return \Capture\StructType\ExtensionAttributes|null
     */
    public function getExtensionAttributes()
    {
        return $this->ExtensionAttributes;
    }

    /**
     * Set ExtensionAttributes value.
     *
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     *
     * @return \Capture\StructType\TransferAtomType
     */
    public function setExtensionAttributes(\Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this->ExtensionAttributes = $extensionAttributes;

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
     * @return \Capture\StructType\TransferAtomType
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
