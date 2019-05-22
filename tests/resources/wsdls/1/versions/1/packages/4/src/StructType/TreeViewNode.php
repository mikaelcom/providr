<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TreeViewNode StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:TreeViewNode.
 */
class TreeViewNode extends AbstractStructBase
{
    /**
     * The Eposta1
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Eposta1;
    /**
     * The Eposta2
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Eposta2;
    /**
     * The GoogleOrgunits
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $GoogleOrgunits;
    /**
     * The Id
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $Id;
    /**
     * The IsSelected
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $IsSelected;
    /**
     * The NodeName
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $NodeName;
    /**
     * The ParentId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $ParentId;

    /**
     * Constructor method for TreeViewNode.
     *
     * @uses TreeViewNode::setEposta1()
     * @uses TreeViewNode::setEposta2()
     * @uses TreeViewNode::setGoogleOrgunits()
     * @uses TreeViewNode::setId()
     * @uses TreeViewNode::setIsSelected()
     * @uses TreeViewNode::setNodeName()
     * @uses TreeViewNode::setParentId()
     *
     * @param string $eposta1
     * @param string $eposta2
     * @param string $googleOrgunits
     * @param int    $id
     * @param bool   $isSelected
     * @param string $nodeName
     * @param int    $parentId
     */
    public function __construct($eposta1 = null, $eposta2 = null, $googleOrgunits = null, $id = null, $isSelected = null, $nodeName = null, $parentId = null)
    {
        $this
            ->setEposta1($eposta1)
            ->setEposta2($eposta2)
            ->setGoogleOrgunits($googleOrgunits)
            ->setId($id)
            ->setIsSelected($isSelected)
            ->setNodeName($nodeName)
            ->setParentId($parentId);
    }

    /**
     * Get Eposta1 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEposta1()
    {
        return isset($this->Eposta1) ? $this->Eposta1 : null;
    }

    /**
     * Set Eposta1 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eposta1
     *
     * @return \StructType\TreeViewNode
     */
    public function setEposta1($eposta1 = null)
    {
        // validation for constraint: string
        if (!is_null($eposta1) && !is_string($eposta1)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eposta1)), __LINE__);
        }
        if (is_null($eposta1) || (is_array($eposta1) && empty($eposta1))) {
            unset($this->Eposta1);
        } else {
            $this->Eposta1 = $eposta1;
        }

        return $this;
    }

    /**
     * Get Eposta2 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEposta2()
    {
        return isset($this->Eposta2) ? $this->Eposta2 : null;
    }

    /**
     * Set Eposta2 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eposta2
     *
     * @return \StructType\TreeViewNode
     */
    public function setEposta2($eposta2 = null)
    {
        // validation for constraint: string
        if (!is_null($eposta2) && !is_string($eposta2)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eposta2)), __LINE__);
        }
        if (is_null($eposta2) || (is_array($eposta2) && empty($eposta2))) {
            unset($this->Eposta2);
        } else {
            $this->Eposta2 = $eposta2;
        }

        return $this;
    }

    /**
     * Get GoogleOrgunits value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getGoogleOrgunits()
    {
        return isset($this->GoogleOrgunits) ? $this->GoogleOrgunits : null;
    }

    /**
     * Set GoogleOrgunits value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $googleOrgunits
     *
     * @return \StructType\TreeViewNode
     */
    public function setGoogleOrgunits($googleOrgunits = null)
    {
        // validation for constraint: string
        if (!is_null($googleOrgunits) && !is_string($googleOrgunits)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($googleOrgunits)), __LINE__);
        }
        if (is_null($googleOrgunits) || (is_array($googleOrgunits) && empty($googleOrgunits))) {
            unset($this->GoogleOrgunits);
        } else {
            $this->GoogleOrgunits = $googleOrgunits;
        }

        return $this;
    }

    /**
     * Get Id value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getId()
    {
        return isset($this->Id) ? $this->Id : null;
    }

    /**
     * Set Id value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $id
     *
     * @return \StructType\TreeViewNode
     */
    public function setId($id = null)
    {
        // validation for constraint: int
        if (!is_null($id) && !is_numeric($id)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($id)), __LINE__);
        }
        if (is_null($id) || (is_array($id) && empty($id))) {
            unset($this->Id);
        } else {
            $this->Id = $id;
        }

        return $this;
    }

    /**
     * Get IsSelected value.
     *
     * @return bool|null
     */
    public function getIsSelected()
    {
        return $this->IsSelected;
    }

    /**
     * Set IsSelected value.
     *
     * @param bool $isSelected
     *
     * @return \StructType\TreeViewNode
     */
    public function setIsSelected($isSelected = null)
    {
        $this->IsSelected = $isSelected;

        return $this;
    }

    /**
     * Get NodeName value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getNodeName()
    {
        return isset($this->NodeName) ? $this->NodeName : null;
    }

    /**
     * Set NodeName value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $nodeName
     *
     * @return \StructType\TreeViewNode
     */
    public function setNodeName($nodeName = null)
    {
        // validation for constraint: string
        if (!is_null($nodeName) && !is_string($nodeName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($nodeName)), __LINE__);
        }
        if (is_null($nodeName) || (is_array($nodeName) && empty($nodeName))) {
            unset($this->NodeName);
        } else {
            $this->NodeName = $nodeName;
        }

        return $this;
    }

    /**
     * Get ParentId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getParentId()
    {
        return isset($this->ParentId) ? $this->ParentId : null;
    }

    /**
     * Set ParentId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $parentId
     *
     * @return \StructType\TreeViewNode
     */
    public function setParentId($parentId = null)
    {
        // validation for constraint: int
        if (!is_null($parentId) && !is_numeric($parentId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($parentId)), __LINE__);
        }
        if (is_null($parentId) || (is_array($parentId) && empty($parentId))) {
            unset($this->ParentId);
        } else {
            $this->ParentId = $parentId;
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
     * @return \StructType\TreeViewNode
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
