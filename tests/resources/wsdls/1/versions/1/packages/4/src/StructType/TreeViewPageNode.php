<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TreeViewPageNode StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:TreeViewPageNode.
 */
class TreeViewPageNode extends TreeViewNode
{
    /**
     * The ChildNodes
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfTreeViewPageNode
     */
    public $ChildNodes;
    /**
     * The IsExpanded
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $IsExpanded;

    /**
     * Constructor method for TreeViewPageNode.
     *
     * @uses TreeViewPageNode::setChildNodes()
     * @uses TreeViewPageNode::setIsExpanded()
     *
     * @param \ArrayType\ArrayOfTreeViewPageNode $childNodes
     * @param bool                               $isExpanded
     */
    public function __construct(\ArrayType\ArrayOfTreeViewPageNode $childNodes = null, $isExpanded = null)
    {
        $this
            ->setChildNodes($childNodes)
            ->setIsExpanded($isExpanded);
    }

    /**
     * Get ChildNodes value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfTreeViewPageNode|null
     */
    public function getChildNodes()
    {
        return isset($this->ChildNodes) ? $this->ChildNodes : null;
    }

    /**
     * Set ChildNodes value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfTreeViewPageNode $childNodes
     *
     * @return \StructType\TreeViewPageNode
     */
    public function setChildNodes(\ArrayType\ArrayOfTreeViewPageNode $childNodes = null)
    {
        if (is_null($childNodes) || (is_array($childNodes) && empty($childNodes))) {
            unset($this->ChildNodes);
        } else {
            $this->ChildNodes = $childNodes;
        }

        return $this;
    }

    /**
     * Get IsExpanded value.
     *
     * @return bool|null
     */
    public function getIsExpanded()
    {
        return $this->IsExpanded;
    }

    /**
     * Set IsExpanded value.
     *
     * @param bool $isExpanded
     *
     * @return \StructType\TreeViewPageNode
     */
    public function setIsExpanded($isExpanded = null)
    {
        $this->IsExpanded = $isExpanded;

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
     * @return \StructType\TreeViewPageNode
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
