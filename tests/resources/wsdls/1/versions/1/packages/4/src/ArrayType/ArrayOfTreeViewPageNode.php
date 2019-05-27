<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfTreeViewPageNode ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfTreeViewPageNode.
 */
class ArrayOfTreeViewPageNode extends AbstractStructArrayBase
{
    /**
     * The TreeViewPageNode
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\TreeViewPageNode[]
     */
    public $TreeViewPageNode;

    /**
     * Constructor method for ArrayOfTreeViewPageNode.
     *
     * @uses ArrayOfTreeViewPageNode::setTreeViewPageNode()
     *
     * @param \StructType\TreeViewPageNode[] $treeViewPageNode
     */
    public function __construct(array $treeViewPageNode = [])
    {
        $this
            ->setTreeViewPageNode($treeViewPageNode);
    }

    /**
     * Get TreeViewPageNode value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\TreeViewPageNode[]|null
     */
    public function getTreeViewPageNode()
    {
        return isset($this->TreeViewPageNode) ? $this->TreeViewPageNode : null;
    }

    /**
     * Set TreeViewPageNode value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\TreeViewPageNode[] $treeViewPageNode
     *
     * @return \ArrayType\ArrayOfTreeViewPageNode
     */
    public function setTreeViewPageNode(array $treeViewPageNode = [])
    {
        foreach ($treeViewPageNode as $arrayOfTreeViewPageNodeTreeViewPageNodeItem) {
            // validation for constraint: itemType
            if (!$arrayOfTreeViewPageNodeTreeViewPageNodeItem instanceof \StructType\TreeViewPageNode) {
                throw new \InvalidArgumentException(sprintf('The TreeViewPageNode property can only contain items of \StructType\TreeViewPageNode, "%s" given', is_object($arrayOfTreeViewPageNodeTreeViewPageNodeItem) ? get_class($arrayOfTreeViewPageNodeTreeViewPageNodeItem) : gettype($arrayOfTreeViewPageNodeTreeViewPageNodeItem)), __LINE__);
            }
        }
        if (is_null($treeViewPageNode) || (is_array($treeViewPageNode) && empty($treeViewPageNode))) {
            unset($this->TreeViewPageNode);
        } else {
            $this->TreeViewPageNode = $treeViewPageNode;
        }

        return $this;
    }

    /**
     * Add item to TreeViewPageNode value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\TreeViewPageNode $item
     *
     * @return \ArrayType\ArrayOfTreeViewPageNode
     */
    public function addToTreeViewPageNode(\StructType\TreeViewPageNode $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\TreeViewPageNode) {
            throw new \InvalidArgumentException(sprintf('The TreeViewPageNode property can only contain items of \StructType\TreeViewPageNode, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->TreeViewPageNode[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\TreeViewPageNode|null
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
     * @return \StructType\TreeViewPageNode|null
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
     * @return \StructType\TreeViewPageNode|null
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
     * @return \StructType\TreeViewPageNode|null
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
     * @return \StructType\TreeViewPageNode|null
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
     * @return string TreeViewPageNode
     */
    public function getAttributeName()
    {
        return 'TreeViewPageNode';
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
     * @return \ArrayType\ArrayOfTreeViewPageNode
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
