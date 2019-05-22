<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfGetWebSiteYoneticileriResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfGetWebSiteYoneticileriResponse.
 */
class ArrayOfGetWebSiteYoneticileriResponse extends AbstractStructArrayBase
{
    /**
     * The GetWebSiteYoneticileriResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GetWebSiteYoneticileriResponse[]
     */
    public $GetWebSiteYoneticileriResponse;

    /**
     * Constructor method for ArrayOfGetWebSiteYoneticileriResponse.
     *
     * @uses ArrayOfGetWebSiteYoneticileriResponse::setGetWebSiteYoneticileriResponse()
     *
     * @param \StructType\GetWebSiteYoneticileriResponse[] $getWebSiteYoneticileriResponse
     */
    public function __construct(array $getWebSiteYoneticileriResponse = [])
    {
        $this
            ->setGetWebSiteYoneticileriResponse($getWebSiteYoneticileriResponse);
    }

    /**
     * Get GetWebSiteYoneticileriResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GetWebSiteYoneticileriResponse[]|null
     */
    public function getGetWebSiteYoneticileriResponse()
    {
        return isset($this->GetWebSiteYoneticileriResponse) ? $this->GetWebSiteYoneticileriResponse : null;
    }

    /**
     * Set GetWebSiteYoneticileriResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\GetWebSiteYoneticileriResponse[] $getWebSiteYoneticileriResponse
     *
     * @return \ArrayType\ArrayOfGetWebSiteYoneticileriResponse
     */
    public function setGetWebSiteYoneticileriResponse(array $getWebSiteYoneticileriResponse = [])
    {
        foreach ($getWebSiteYoneticileriResponse as $arrayOfGetWebSiteYoneticileriResponseGetWebSiteYoneticileriResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfGetWebSiteYoneticileriResponseGetWebSiteYoneticileriResponseItem instanceof \StructType\GetWebSiteYoneticileriResponse) {
                throw new \InvalidArgumentException(sprintf('The GetWebSiteYoneticileriResponse property can only contain items of \StructType\GetWebSiteYoneticileriResponse, "%s" given', is_object($arrayOfGetWebSiteYoneticileriResponseGetWebSiteYoneticileriResponseItem) ? get_class($arrayOfGetWebSiteYoneticileriResponseGetWebSiteYoneticileriResponseItem) : gettype($arrayOfGetWebSiteYoneticileriResponseGetWebSiteYoneticileriResponseItem)), __LINE__);
            }
        }
        if (is_null($getWebSiteYoneticileriResponse) || (is_array($getWebSiteYoneticileriResponse) && empty($getWebSiteYoneticileriResponse))) {
            unset($this->GetWebSiteYoneticileriResponse);
        } else {
            $this->GetWebSiteYoneticileriResponse = $getWebSiteYoneticileriResponse;
        }

        return $this;
    }

    /**
     * Add item to GetWebSiteYoneticileriResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\GetWebSiteYoneticileriResponse $item
     *
     * @return \ArrayType\ArrayOfGetWebSiteYoneticileriResponse
     */
    public function addToGetWebSiteYoneticileriResponse(\StructType\GetWebSiteYoneticileriResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\GetWebSiteYoneticileriResponse) {
            throw new \InvalidArgumentException(sprintf('The GetWebSiteYoneticileriResponse property can only contain items of \StructType\GetWebSiteYoneticileriResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->GetWebSiteYoneticileriResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\GetWebSiteYoneticileriResponse|null
     */
    public function current()
    {
        return parent::current();
    }

    /**
     * Returns the indexed element.
     *
     * @see AbstractStructArrayBase::item()
     *
     * @param int $index
     *
     * @return \StructType\GetWebSiteYoneticileriResponse|null
     */
    public function item($index)
    {
        return parent::item($index);
    }

    /**
     * Returns the first element.
     *
     * @see AbstractStructArrayBase::first()
     *
     * @return \StructType\GetWebSiteYoneticileriResponse|null
     */
    public function first()
    {
        return parent::first();
    }

    /**
     * Returns the last element.
     *
     * @see AbstractStructArrayBase::last()
     *
     * @return \StructType\GetWebSiteYoneticileriResponse|null
     */
    public function last()
    {
        return parent::last();
    }

    /**
     * Returns the element at the offset.
     *
     * @see AbstractStructArrayBase::offsetGet()
     *
     * @param int $offset
     *
     * @return \StructType\GetWebSiteYoneticileriResponse|null
     */
    public function offsetGet($offset)
    {
        return parent::offsetGet($offset);
    }

    /**
     * Returns the attribute name.
     *
     * @see AbstractStructArrayBase::getAttributeName()
     *
     * @return string GetWebSiteYoneticileriResponse
     */
    public function getAttributeName()
    {
        return 'GetWebSiteYoneticileriResponse';
    }

    /**
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructArrayBase::__set_state()
     *
     * @uses AbstractStructArrayBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \ArrayType\ArrayOfGetWebSiteYoneticileriResponse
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
