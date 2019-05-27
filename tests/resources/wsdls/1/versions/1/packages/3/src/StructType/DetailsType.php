<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for detailsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class DetailsType extends AbstractStructBase
{
    /**
     * The emailAddress
     * Meta informations extracted from the WSDL
     * - documentation: The e-mail address through which the contact can be directly accessed
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var string[]
     */
    public $emailAddress;
    /**
     * The webAddress
     * Meta informations extracted from the WSDL
     * - documentation: The web address where additional information can be found regarding the company
     * - minOccurs: 0.
     *
     * @var string
     */
    public $webAddress;
    /**
     * The address
     * Meta informations extracted from the WSDL
     * - documentation: The organisation address is also the professional address of the contact in the context of the content being described and in relation to the contact occupation provided in the contact details
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\AddressType
     */
    public $address;
    /**
     * The telephoneNumber
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $telephoneNumber;
    /**
     * The mobileTelephoneNumber
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $mobileTelephoneNumber;
    /**
     * The typeLabel.
     *
     * @var string
     */
    public $typeLabel;
    /**
     * The typeDefinition.
     *
     * @var string
     */
    public $typeDefinition;
    /**
     * The typeLink.
     *
     * @var string
     */
    public $typeLink;
    /**
     * The typeLanguage.
     *
     * @var string
     */
    public $typeLanguage;

    /**
     * Constructor method for detailsType.
     *
     * @uses DetailsType::setEmailAddress()
     * @uses DetailsType::setWebAddress()
     * @uses DetailsType::setAddress()
     * @uses DetailsType::setTelephoneNumber()
     * @uses DetailsType::setMobileTelephoneNumber()
     * @uses DetailsType::setTypeLabel()
     * @uses DetailsType::setTypeDefinition()
     * @uses DetailsType::setTypeLink()
     * @uses DetailsType::setTypeLanguage()
     *
     * @param string[]                        $emailAddress
     * @param string                          $webAddress
     * @param \Capture\StructType\AddressType $address
     * @param string                          $telephoneNumber
     * @param string                          $mobileTelephoneNumber
     * @param string                          $typeLabel
     * @param string                          $typeDefinition
     * @param string                          $typeLink
     * @param string                          $typeLanguage
     */
    public function __construct(array $emailAddress = [], $webAddress = null, \Capture\StructType\AddressType $address = null, $telephoneNumber = null, $mobileTelephoneNumber = null, $typeLabel = null, $typeDefinition = null, $typeLink = null, $typeLanguage = null)
    {
        $this
            ->setEmailAddress($emailAddress)
            ->setWebAddress($webAddress)
            ->setAddress($address)
            ->setTelephoneNumber($telephoneNumber)
            ->setMobileTelephoneNumber($mobileTelephoneNumber)
            ->setTypeLabel($typeLabel)
            ->setTypeDefinition($typeDefinition)
            ->setTypeLink($typeLink)
            ->setTypeLanguage($typeLanguage);
    }

    /**
     * Get emailAddress value.
     *
     * @return string[]|null
     */
    public function getEmailAddress()
    {
        return $this->emailAddress;
    }

    /**
     * Set emailAddress value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string[] $emailAddress
     *
     * @return \Capture\StructType\DetailsType
     */
    public function setEmailAddress(array $emailAddress = [])
    {
        foreach ($emailAddress as $detailsTypeEmailAddressItem) {
            // validation for constraint: itemType
            if (!is_string($detailsTypeEmailAddressItem)) {
                throw new \InvalidArgumentException(sprintf('The emailAddress property can only contain items of string, "%s" given', is_object($detailsTypeEmailAddressItem) ? get_class($detailsTypeEmailAddressItem) : gettype($detailsTypeEmailAddressItem)), __LINE__);
            }
        }
        $this->emailAddress = $emailAddress;

        return $this;
    }

    /**
     * Add item to emailAddress value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string $item
     *
     * @return \Capture\StructType\DetailsType
     */
    public function addToEmailAddress($item)
    {
        // validation for constraint: itemType
        if (!is_string($item)) {
            throw new \InvalidArgumentException(sprintf('The emailAddress property can only contain items of string, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->emailAddress[] = $item;

        return $this;
    }

    /**
     * Get webAddress value.
     *
     * @return string|null
     */
    public function getWebAddress()
    {
        return $this->webAddress;
    }

    /**
     * Set webAddress value.
     *
     * @param string $webAddress
     *
     * @return \Capture\StructType\DetailsType
     */
    public function setWebAddress($webAddress = null)
    {
        // validation for constraint: string
        if (!is_null($webAddress) && !is_string($webAddress)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($webAddress)), __LINE__);
        }
        $this->webAddress = $webAddress;

        return $this;
    }

    /**
     * Get address value.
     *
     * @return \Capture\StructType\AddressType|null
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * Set address value.
     *
     * @param \Capture\StructType\AddressType $address
     *
     * @return \Capture\StructType\DetailsType
     */
    public function setAddress(\Capture\StructType\AddressType $address = null)
    {
        $this->address = $address;

        return $this;
    }

    /**
     * Get telephoneNumber value.
     *
     * @return string|null
     */
    public function getTelephoneNumber()
    {
        return $this->telephoneNumber;
    }

    /**
     * Set telephoneNumber value.
     *
     * @param string $telephoneNumber
     *
     * @return \Capture\StructType\DetailsType
     */
    public function setTelephoneNumber($telephoneNumber = null)
    {
        // validation for constraint: string
        if (!is_null($telephoneNumber) && !is_string($telephoneNumber)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($telephoneNumber)), __LINE__);
        }
        $this->telephoneNumber = $telephoneNumber;

        return $this;
    }

    /**
     * Get mobileTelephoneNumber value.
     *
     * @return string|null
     */
    public function getMobileTelephoneNumber()
    {
        return $this->mobileTelephoneNumber;
    }

    /**
     * Set mobileTelephoneNumber value.
     *
     * @param string $mobileTelephoneNumber
     *
     * @return \Capture\StructType\DetailsType
     */
    public function setMobileTelephoneNumber($mobileTelephoneNumber = null)
    {
        // validation for constraint: string
        if (!is_null($mobileTelephoneNumber) && !is_string($mobileTelephoneNumber)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($mobileTelephoneNumber)), __LINE__);
        }
        $this->mobileTelephoneNumber = $mobileTelephoneNumber;

        return $this;
    }

    /**
     * Get typeLabel value.
     *
     * @return string|null
     */
    public function getTypeLabel()
    {
        return $this->typeLabel;
    }

    /**
     * Set typeLabel value.
     *
     * @param string $typeLabel
     *
     * @return \Capture\StructType\DetailsType
     */
    public function setTypeLabel($typeLabel = null)
    {
        // validation for constraint: string
        if (!is_null($typeLabel) && !is_string($typeLabel)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeLabel)), __LINE__);
        }
        $this->typeLabel = $typeLabel;

        return $this;
    }

    /**
     * Get typeDefinition value.
     *
     * @return string|null
     */
    public function getTypeDefinition()
    {
        return $this->typeDefinition;
    }

    /**
     * Set typeDefinition value.
     *
     * @param string $typeDefinition
     *
     * @return \Capture\StructType\DetailsType
     */
    public function setTypeDefinition($typeDefinition = null)
    {
        // validation for constraint: string
        if (!is_null($typeDefinition) && !is_string($typeDefinition)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeDefinition)), __LINE__);
        }
        $this->typeDefinition = $typeDefinition;

        return $this;
    }

    /**
     * Get typeLink value.
     *
     * @return string|null
     */
    public function getTypeLink()
    {
        return $this->typeLink;
    }

    /**
     * Set typeLink value.
     *
     * @param string $typeLink
     *
     * @return \Capture\StructType\DetailsType
     */
    public function setTypeLink($typeLink = null)
    {
        // validation for constraint: string
        if (!is_null($typeLink) && !is_string($typeLink)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeLink)), __LINE__);
        }
        $this->typeLink = $typeLink;

        return $this;
    }

    /**
     * Get typeLanguage value.
     *
     * @return string|null
     */
    public function getTypeLanguage()
    {
        return $this->typeLanguage;
    }

    /**
     * Set typeLanguage value.
     *
     * @param string $typeLanguage
     *
     * @return \Capture\StructType\DetailsType
     */
    public function setTypeLanguage($typeLanguage = null)
    {
        // validation for constraint: string
        if (!is_null($typeLanguage) && !is_string($typeLanguage)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeLanguage)), __LINE__);
        }
        $this->typeLanguage = $typeLanguage;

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
     * @return \Capture\StructType\DetailsType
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
