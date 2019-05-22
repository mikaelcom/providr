<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SetAvoidFavorRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:SetAvoidFavorRequestBody.
 */
class SetAvoidFavorRequestBody extends AbstractStructBase
{
    /**
     * The ActionItems
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfAvoidFavorSet
     */
    public $ActionItems;

    /**
     * Constructor method for SetAvoidFavorRequestBody.
     *
     * @uses SetAvoidFavorRequestBody::setActionItems()
     *
     * @param \ArrayType\ArrayOfAvoidFavorSet $actionItems
     */
    public function __construct(\ArrayType\ArrayOfAvoidFavorSet $actionItems = null)
    {
        $this
            ->setActionItems($actionItems);
    }

    /**
     * Get ActionItems value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfAvoidFavorSet|null
     */
    public function getActionItems()
    {
        return isset($this->ActionItems) ? $this->ActionItems : null;
    }

    /**
     * Set ActionItems value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfAvoidFavorSet $actionItems
     *
     * @return \StructType\SetAvoidFavorRequestBody
     */
    public function setActionItems(\ArrayType\ArrayOfAvoidFavorSet $actionItems = null)
    {
        if (is_null($actionItems) || (is_array($actionItems) && empty($actionItems))) {
            unset($this->ActionItems);
        } else {
            $this->ActionItems = $actionItems;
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
     * @return \StructType\SetAvoidFavorRequestBody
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
