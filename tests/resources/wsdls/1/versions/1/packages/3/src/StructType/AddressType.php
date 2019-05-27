<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for addressType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Provides address details for an organisation.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class AddressType extends AbstractStructBase
{
    /**
     * The addressLine
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType[]
     */
    public $addressLine;
    /**
     * The addressTownCity
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType
     */
    public $addressTownCity;
    /**
     * The addressCountyState
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType
     */
    public $addressCountyState;
    /**
     * The addressDeliveryCode
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $addressDeliveryCode;
    /**
     * The country
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Country
     */
    public $country;

    /**
     * Constructor method for addressType.
     *
     * @uses AddressType::setAddressLine()
     * @uses AddressType::setAddressTownCity()
     * @uses AddressType::setAddressCountyState()
     * @uses AddressType::setAddressDeliveryCode()
     * @uses AddressType::setCountry()
     *
     * @param \Capture\StructType\TextElementType[] $addressLine
     * @param \Capture\StructType\TextElementType   $addressTownCity
     * @param \Capture\StructType\TextElementType   $addressCountyState
     * @param string                                $addressDeliveryCode
     * @param \Capture\StructType\Country           $country
     */
    public function __construct(array $addressLine = [], \Capture\StructType\TextElementType $addressTownCity = null, \Capture\StructType\TextElementType $addressCountyState = null, $addressDeliveryCode = null, \Capture\StructType\Country $country = null)
    {
        $this
            ->setAddressLine($addressLine)
            ->setAddressTownCity($addressTownCity)
            ->setAddressCountyState($addressCountyState)
            ->setAddressDeliveryCode($addressDeliveryCode)
            ->setCountry($country);
    }

    /**
     * Get addressLine value.
     *
     * @return \Capture\StructType\TextElementType[]|null
     */
    public function getAddressLine()
    {
        return $this->addressLine;
    }

    /**
     * Set addressLine value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType[] $addressLine
     *
     * @return \Capture\StructType\AddressType
     */
    public function setAddressLine(array $addressLine = [])
    {
        foreach ($addressLine as $addressTypeAddressLineItem) {
            // validation for constraint: itemType
            if (!$addressTypeAddressLineItem instanceof \Capture\StructType\TextElementType) {
                throw new \InvalidArgumentException(sprintf('The addressLine property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($addressTypeAddressLineItem) ? get_class($addressTypeAddressLineItem) : gettype($addressTypeAddressLineItem)), __LINE__);
            }
        }
        $this->addressLine = $addressLine;

        return $this;
    }

    /**
     * Add item to addressLine value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType $item
     *
     * @return \Capture\StructType\AddressType
     */
    public function addToAddressLine(\Capture\StructType\TextElementType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TextElementType) {
            throw new \InvalidArgumentException(sprintf('The addressLine property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->addressLine[] = $item;

        return $this;
    }

    /**
     * Get addressTownCity value.
     *
     * @return \Capture\StructType\TextElementType|null
     */
    public function getAddressTownCity()
    {
        return $this->addressTownCity;
    }

    /**
     * Set addressTownCity value.
     *
     * @param \Capture\StructType\TextElementType $addressTownCity
     *
     * @return \Capture\StructType\AddressType
     */
    public function setAddressTownCity(\Capture\StructType\TextElementType $addressTownCity = null)
    {
        $this->addressTownCity = $addressTownCity;

        return $this;
    }

    /**
     * Get addressCountyState value.
     *
     * @return \Capture\StructType\TextElementType|null
     */
    public function getAddressCountyState()
    {
        return $this->addressCountyState;
    }

    /**
     * Set addressCountyState value.
     *
     * @param \Capture\StructType\TextElementType $addressCountyState
     *
     * @return \Capture\StructType\AddressType
     */
    public function setAddressCountyState(\Capture\StructType\TextElementType $addressCountyState = null)
    {
        $this->addressCountyState = $addressCountyState;

        return $this;
    }

    /**
     * Get addressDeliveryCode value.
     *
     * @return string|null
     */
    public function getAddressDeliveryCode()
    {
        return $this->addressDeliveryCode;
    }

    /**
     * Set addressDeliveryCode value.
     *
     * @param string $addressDeliveryCode
     *
     * @return \Capture\StructType\AddressType
     */
    public function setAddressDeliveryCode($addressDeliveryCode = null)
    {
        // validation for constraint: string
        if (!is_null($addressDeliveryCode) && !is_string($addressDeliveryCode)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($addressDeliveryCode)), __LINE__);
        }
        $this->addressDeliveryCode = $addressDeliveryCode;

        return $this;
    }

    /**
     * Get country value.
     *
     * @return \Capture\StructType\Country|null
     */
    public function getCountry()
    {
        return $this->country;
    }

    /**
     * Set country value.
     *
     * @param \Capture\StructType\Country $country
     *
     * @return \Capture\StructType\AddressType
     */
    public function setCountry(\Capture\StructType\Country $country = null)
    {
        $this->country = $country;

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
     * @return \Capture\StructType\AddressType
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
