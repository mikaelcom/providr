<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfTreeViewNode ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfTreeViewNode.
 */
class ArrayOfTreeViewNode extends AbstractStructArrayBase
{
    /**
     * The TreeViewNode
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\TreeViewNode[]
     */
    public $TreeViewNode;

    /**
     * Constructor method for ArrayOfTreeViewNode.
     *
     * @uses ArrayOfTreeViewNode::setTreeViewNode()
     *
     * @param \StructType\TreeViewNode[] $treeViewNode
     */
    public function __construct(array $treeViewNode = [])
    {
        $this
            ->setTreeViewNode($treeViewNode);
    }

    /**
     * Get TreeViewNode value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\TreeViewNode[]|null
     */
    public function getTreeViewNode()
    {
        return isset($this->TreeViewNode) ? $this->TreeViewNode : null;
    }

    /**
     * Set TreeViewNode value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\TreeViewNode[] $treeViewNode
     *
     * @return \ArrayType\ArrayOfTreeViewNode
     */
    public function setTreeViewNode(array $treeViewNode = [])
    {
        foreach ($treeViewNode as $arrayOfTreeViewNodeTreeViewNodeItem) {
            // validation for constraint: itemType
            if (!$arrayOfTreeViewNodeTreeViewNodeItem instanceof \StructType\TreeViewNode) {
                throw new \InvalidArgumentException(sprintf('The TreeViewNode property can only contain items of \StructType\TreeViewNode, "%s" given', is_object($arrayOfTreeViewNodeTreeViewNodeItem) ? get_class($arrayOfTreeViewNodeTreeViewNodeItem) : gettype($arrayOfTreeViewNodeTreeViewNodeItem)), __LINE__);
            }
        }
        if (is_null($treeViewNode) || (is_array($treeViewNode) && empty($treeViewNode))) {
            unset($this->TreeViewNode);
        } else {
            $this->TreeViewNode = $treeViewNode;
        }

        return $this;
    }

    /**
     * Add item to TreeViewNode value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\TreeViewNode $item
     *
     * @return \ArrayType\ArrayOfTreeViewNode
     */
    public function addToTreeViewNode(\StructType\TreeViewNode $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\TreeViewNode) {
            throw new \InvalidArgumentException(sprintf('The TreeViewNode property can only contain items of \StructType\TreeViewNode, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->TreeViewNode[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\TreeViewNode|null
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
     * @return \StructType\TreeViewNode|null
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
     * @return \StructType\TreeViewNode|null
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
     * @return \StructType\TreeViewNode|null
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
     * @return \StructType\TreeViewNode|null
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
     * @return string TreeViewNode
     */
    public function getAttributeName()
    {
        return 'TreeViewNode';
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
     * @return \ArrayType\ArrayOfTreeViewNode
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
